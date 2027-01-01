<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Breadcrumb\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Controller\ArgumentResolver;
use Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestAttributeValueResolver;
use Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestValueResolver;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;
use Symfony\UX\Breadcrumb\ParentCrumbArgumentResolver;
use Symfony\UX\Breadcrumb\ParentCrumbCollector;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\InferredRouteController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Product;

#[CoversClass(ParentCrumbArgumentResolver::class)]
final class ParentCrumbArgumentResolverTest extends TestCase
{
    public function testTheArgumentsOfAnAncestorActionAreResolvedFromTheRouteParameters(): void
    {
        [$provider, $trail] = $this->provider(['slug' => 'red-boots']);

        $context = $provider($trail[1]);

        self::assertInstanceOf(Product::class, $context['product'] ?? null);
        self::assertSame('red-boots', $context['product']->slug);
    }

    public function testTheContextHoldsOnlyTheArgumentsTheCrumbNames(): void
    {
        $collector = $this->collector();
        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'reviews'])]);
        $provider = new ParentCrumbArgumentResolver($collector, $this->argumentResolver())->contextProvider(Request::create('/'), 'inferred_edit', ['slug' => 'red-boots']);

        $context = $provider($trail[0]);

        self::assertSame(['product'], array_keys($context ?? []));
    }

    public function testACrumbThatNamesNoArgumentGetsAnEmptyContext(): void
    {
        [$provider, $trail] = $this->provider(['slug' => 'red-boots']);

        $context = $provider($trail[0]);

        self::assertSame([], $context);
    }

    public function testACrumbOfTheCurrentActionHasNoContextOfItsOwn(): void
    {
        [$provider, $trail] = $this->provider(['slug' => 'red-boots']);

        $context = $provider($trail[2]);

        self::assertNull($context);
    }

    public function testTheArgumentsOfAnActionAreResolvedOnce(): void
    {
        $calls = 0;
        $counting = new class($calls) implements ValueResolverInterface {
            public function __construct(private int &$calls)
            {
            }

            public function resolve(Request $request, ArgumentMetadata $argument): iterable
            {
                ++$this->calls;

                return Product::class === $argument->getType() ? [new Product()] : [];
            }
        };
        [$provider, $trail] = $this->provider(['slug' => 'red-boots'], $counting);

        $provider($trail[1]);
        $provider($trail[1]);

        self::assertSame(1, $calls);
    }

    public function testAnArgumentThatCannotBeResolvedLeavesTheContextEmpty(): void
    {
        $failing = new class implements ValueResolverInterface {
            public function resolve(Request $request, ArgumentMetadata $argument): iterable
            {
                throw new NotFoundHttpException();
            }
        };
        [$provider, $trail] = $this->provider(['slug' => 'red-boots'], $failing);

        $context = $provider($trail[1]);

        self::assertSame([], $context);
    }

    public function testAnArgumentMappedFromTheRequestPayloadIsLeftOutOfTheContext(): void
    {
        $mapped = new class implements ValueResolverInterface {
            public function resolve(Request $request, ArgumentMetadata $argument): iterable
            {
                return Product::class === $argument->getType() ? [new MapQueryString()] : [];
            }
        };
        [$provider, $trail] = $this->provider(['slug' => 'red-boots'], $mapped);

        $context = $provider($trail[1]);

        self::assertSame([], $context);
    }

    public function testTheCurrentRequestAttributesAreNotSeenByTheAncestor(): void
    {
        $request = Request::create('/');
        $request->attributes->set('slug', 'from-the-request');
        $request->attributes->set('leaked', 'value');
        $seen = [];
        $spy = new class($seen) implements ValueResolverInterface {
            public function __construct(private array &$seen)
            {
            }

            public function resolve(Request $request, ArgumentMetadata $argument): iterable
            {
                $this->seen = $request->attributes->all();

                return Product::class === $argument->getType() ? [new Product()] : [];
            }
        };
        [$provider, $trail] = $this->provider(['slug' => 'red-boots'], $spy, $request);

        $provider($trail[1]);

        self::assertSame(['slug' => 'red-boots', '_route' => 'inferred_edit', '_route_params' => ['slug' => 'red-boots']], $seen);
    }

    /**
     * @param array<string, string> $routeParameters
     *
     * @return array{\Closure(Breadcrumb): ?array<string, mixed>, list<Breadcrumb>}
     */
    private function provider(array $routeParameters, ?ValueResolverInterface $products = null, ?Request $request = null): array
    {
        $collector = $this->collector();
        $trail = $collector->collect([InferredRouteController::class, 'edit'], $this->attributesOfEdit());
        $resolver = new ParentCrumbArgumentResolver($collector, $this->argumentResolver($products));

        return [$resolver->contextProvider($request ?? Request::create('/'), 'inferred_edit', $routeParameters), $trail];
    }

    /**
     * @return list<Breadcrumb>
     */
    private function attributesOfEdit(): array
    {
        return array_map(
            static fn (\ReflectionAttribute $attribute): Breadcrumb => $attribute->newInstance(),
            new \ReflectionMethod(InferredRouteController::class, 'edit')->getAttributes(Breadcrumb::class),
        );
    }

    private function argumentResolver(?ValueResolverInterface $products = null): ArgumentResolver
    {
        $products ??= new class implements ValueResolverInterface {
            public function resolve(Request $request, ArgumentMetadata $argument): iterable
            {
                return Product::class === $argument->getType() ? [new Product(slug: $request->attributes->getString('slug'))] : [];
            }
        };

        return new ArgumentResolver(null, [$products, new RequestAttributeValueResolver(), new RequestValueResolver()]);
    }

    private function collector(): ParentCrumbCollector
    {
        $routes = new RouteCollection();
        $routes->add('inferred_index', new Route('/inferred', ['_controller' => [InferredRouteController::class, 'index']]));
        $routes->add('inferred_view', new Route('/inferred/{slug}', ['_controller' => [InferredRouteController::class, 'view']]));
        $router = $this->createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routes);

        return new ParentCrumbCollector($router);
    }
}
