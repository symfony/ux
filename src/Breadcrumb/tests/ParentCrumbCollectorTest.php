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
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;
use Symfony\UX\Breadcrumb\Exception\LogicException;
use Symfony\UX\Breadcrumb\ParentCrumbChecker;
use Symfony\UX\Breadcrumb\ParentCrumbCollector;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\AdminProductController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\ArgumentlessNameController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\CatalogController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\InferredInvokableController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\InferredRouteController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\InvalidParentController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\NonAsciiArgumentController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\ProductEditController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\ProductIndexController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\ProductNameController;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Controller\ProductViewController;

#[CoversClass(ParentCrumbCollector::class)]
final class ParentCrumbCollectorTest extends TestCase
{
    public function testAnActionWithoutAParentGetsItsClassAndMethodCrumbs(): void
    {
        $labels = $this->labels([AdminProductController::class, 'view']);

        self::assertSame(
            ['product.index.breadcrumb', 'product.view.breadcrumb'],
            $labels,
        );
    }

    public function testAnInvokableClassParentContributesItsWholeTrail(): void
    {
        $labels = $this->labels(new ProductEditController());

        self::assertSame(
            ['product.index.breadcrumb', 'product.view.breadcrumb', 'product.edit.breadcrumb'],
            $labels,
        );
    }

    public function testARouteNameParentResolvesToItsController(): void
    {
        $labels = $this->labels([new CatalogController(), 'edit']);

        self::assertSame(
            ['product.index.breadcrumb', 'product.view.breadcrumb', 'product.edit.breadcrumb'],
            $labels,
            'The method-level parent replaces the class head, so the class crumb appears once.',
        );
    }

    public function testAnActionParentChainsAcrossSeveralLevels(): void
    {
        $labels = $this->labels([CatalogController::class, 'history']);

        self::assertSame(
            ['product.index.breadcrumb', 'product.view.breadcrumb', 'product.edit.breadcrumb', 'product.history.breadcrumb'],
            $labels,
        );
    }

    public function testAStringActionControllerIsSupported(): void
    {
        $labels = $this->labels(CatalogController::class.'::history');

        self::assertSame(
            ['product.index.breadcrumb', 'product.view.breadcrumb', 'product.edit.breadcrumb', 'product.history.breadcrumb'],
            $labels,
        );
    }

    public function testAClosureControllerChainsFromTheCrumbsItWasGiven(): void
    {
        $trail = $this->collector()->collect(
            static fn (): null => null,
            [new Breadcrumb('closure', parent: ProductIndexController::class)],
        );

        self::assertSame(['product.index.breadcrumb', 'closure'], self::labelsOf($trail));
    }

    public function testAnAncestorKeepsItsOwnRouteAndParameters(): void
    {
        $trail = $this->collector()->collect(new ProductEditController(), $this->attributesOf(new ProductEditController()));

        self::assertSame('product_view', $trail[1]->route);
        self::assertSame(['slug'], $trail[1]->parameters);
    }

    public function testACycleIsRejected(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(InvalidParentController::class.'::first -> '.InvalidParentController::class.'::second -> '.InvalidParentController::class.'::first');

        $this->labels([InvalidParentController::class, 'first']);
    }

    public function testAnActionThatIsItsOwnParentIsRejected(): void
    {
        $this->expectException(LogicException::class);

        $this->labels([InvalidParentController::class, 'self']);
    }

    public function testAnUnknownRouteIsRejected(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('"no_such_route"');

        $this->labels([InvalidParentController::class, 'unknownRoute']);
    }

    public function testAMissingActionIsRejected(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(InvalidParentController::class.'::missing');

        $this->labels([InvalidParentController::class, 'missingMethod']);
    }

    public function testAnActionWrittenAsAStringIsRejected(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('"string action"');

        $this->labels([InvalidParentController::class, 'stringAction']);
    }

    public function testAnActionArrayWithoutAMethodIsRejected(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('"malformed"');

        $this->labels([InvalidParentController::class, 'malformedAction']);
    }

    public function testAParentBelowTheFirstCrumbOfALevelIsRejected(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('"misplaced"');

        $this->labels([InvalidParentController::class, 'misplaced']);
    }

    public function testAnUnreflectableRouteControllerIsRejected(): void
    {
        $collector = new ParentCrumbCollector($this->router(['service_route' => 'app.some_service::action']));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('"service_route"');

        $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: 'service_route')]);
    }

    public function testTheRouteMapIsReadOnceAndStoredInTheCache(): void
    {
        $cache = new ArrayAdapter();
        $leaf = [new Breadcrumb('leaf', parent: 'catalog_view')];

        new ParentCrumbCollector($this->router(), $cache)->collect(static fn (): null => null, $leaf);

        $router = $this->createMock(RouterInterface::class);
        $router->expects(self::never())->method('getRouteCollection');

        $trail = new ParentCrumbCollector($router, $cache)->collect(static fn (): null => null, $leaf);

        self::assertSame(['product.index.breadcrumb', 'product.view.breadcrumb', 'leaf'], self::labelsOf($trail));
    }

    public function testALocalizedRouteResolvesByItsCanonicalName(): void
    {
        $routes = new RouteCollection();
        foreach (['en' => '/products/{slug}', 'fr' => '/produits/{slug}'] as $locale => $path) {
            $routes->add('localized_view.'.$locale, new Route($path, ['_controller' => ProductViewController::class, '_canonical_route' => 'localized_view', '_locale' => $locale]));
        }
        $router = $this->createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routes);

        $trail = new ParentCrumbCollector($router)->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: 'localized_view')]);

        self::assertSame(['product.index.breadcrumb', 'product.view.breadcrumb', 'leaf'], self::labelsOf($trail));
    }

    public function testTheCrumbsTheKernelGaveWinOverTheDeclaredOnes(): void
    {
        $trail = $this->collector()->collect(
            [CatalogController::class, 'edit'],
            [new Breadcrumb('replaced', parent: ProductIndexController::class)],
        );

        self::assertSame(['product.index.breadcrumb', 'replaced'], self::labelsOf($trail));
    }

    public function testAFirstClassCallableIsCollectedLikeItsAction(): void
    {
        $labels = $this->labels(new CatalogController()->edit(...));

        self::assertSame(
            ['product.index.breadcrumb', 'product.view.breadcrumb', 'product.edit.breadcrumb'],
            $labels,
        );
    }

    public function testReplacedCrumbsDoNotResolveTheDeclaredParent(): void
    {
        $trail = $this->collector()->collect(
            [InvalidParentController::class, 'unknownRoute'],
            [new Breadcrumb('replaced', parent: ProductIndexController::class)],
        );

        self::assertSame(['product.index.breadcrumb', 'replaced'], self::labelsOf($trail));
    }

    public function testReplacedCrumbsStartAtTheirLastParent(): void
    {
        $collector = $this->collector();
        $crumbs = [
            new Breadcrumb('class level', parent: ProductIndexController::class),
            new Breadcrumb('method level'),
            new Breadcrumb('late', parent: ProductIndexController::class),
            new Breadcrumb('leaf'),
        ];

        $trail = $collector->collect([CatalogController::class, 'index'], $crumbs);

        self::assertSame(['product.index.breadcrumb', 'late', 'leaf'], self::labelsOf($trail));
    }

    public function testCrumbsKeptFromAControllerWithClassCrumbsAreCollectedOnOneWithout(): void
    {
        $collector = $this->collector();
        $crumbs = $this->attributesOf([CatalogController::class, 'history']);

        $trail = $collector->collect(new NonAsciiArgumentController(), $crumbs);

        self::assertSame(['product.index.breadcrumb', 'product.view.breadcrumb', 'product.edit.breadcrumb', 'product.history.breadcrumb'], self::labelsOf($trail));
    }

    public function testAClosureControllerKeepingTheCrumbsOfAClassWithAParentIsCollected(): void
    {
        $collector = $this->collector();
        $crumbs = $this->attributesOf([CatalogController::class, 'history']);

        $trail = $collector->collect(static fn (): null => null, $crumbs);

        self::assertSame(['product.index.breadcrumb', 'product.view.breadcrumb', 'product.edit.breadcrumb', 'product.history.breadcrumb'], self::labelsOf($trail));
    }

    public function testResetForgetsTheRouteMap(): void
    {
        $before = new RouteCollection();
        $before->add('moved', new Route('/moved', ['_controller' => ProductIndexController::class]));
        $after = new RouteCollection();
        $after->add('moved', new Route('/moved', ['_controller' => ProductViewController::class]));
        $router = $this->createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($before, $after);

        $collector = new ParentCrumbCollector($router);
        $leaf = [new Breadcrumb('leaf', parent: 'moved')];
        $before = $collector->collect(static fn (): null => null, $leaf);

        $collector->reset();
        $after = $collector->collect(static fn (): null => null, $leaf);

        self::assertSame(['product.index.breadcrumb', 'leaf'], self::labelsOf($before));
        self::assertSame(['product.index.breadcrumb', 'product.view.breadcrumb', 'leaf'], self::labelsOf($after));
    }

    public function testAnAncestorReadingAnArgumentItsOwnActionLacksIsRejectedByTheChecker(): void
    {
        $collector = new ParentCrumbCollector($this->router(), checker: new ParentCrumbChecker());
        $leaf = [new Breadcrumb('leaf', parent: ArgumentlessNameController::class)];

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(\sprintf('The breadcrumb "{name:product}" of "%1$s" reads the argument "$product", which "%1$s::__invoke()" does not have.', ArgumentlessNameController::class));

        $collector->collect(static fn (): null => null, $leaf, ['slug' => 'blue-sneakers']);
    }

    public function testAnAncestorReadingAnArgumentItsOwnActionHasIsAcceptedWhateverTheCurrentActionTakes(): void
    {
        $collector = new ParentCrumbCollector($this->router(), checker: new ParentCrumbChecker());
        $leaf = [new Breadcrumb('leaf', parent: ProductNameController::class)];

        $trail = $collector->collect(static fn (): null => null, $leaf, ['slug' => 'blue-sneakers']);

        self::assertSame(['{name:product}', 'leaf'], self::labelsOf($trail));
    }

    public function testTheActionsOwnCrumbsAreNotChecked(): void
    {
        $collector = new ParentCrumbCollector($this->router(), checker: new ParentCrumbChecker());
        $leaf = [new Breadcrumb('{name:product}', parent: ProductIndexController::class)];

        $trail = $collector->collect(static fn (): null => null, $leaf);

        self::assertSame(['product.index.breadcrumb', '{name:product}'], self::labelsOf($trail));
    }

    public function testTheActionOfAnAncestorCrumbIsKnown(): void
    {
        $collector = $this->collector();

        $trail = $collector->collect([CatalogController::class, 'edit'], $this->attributesOf([CatalogController::class, 'edit']));

        self::assertSame([CatalogController::class, 'view'], $collector->actionOf($trail[0]));
        self::assertSame([CatalogController::class, 'view'], $collector->actionOf($trail[1]));
        self::assertNull($collector->actionOf($trail[2]), 'The crumbs of the current action are not ancestors.');
    }

    public function testTheActionOfAnInferredAncestorCrumbIsKnown(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $trail = $collector->collect([InferredRouteController::class, 'edit'], $this->attributesOf([InferredRouteController::class, 'edit']));

        self::assertSame([InferredRouteController::class, 'index'], $collector->actionOf($trail[0]));
        self::assertSame([InferredRouteController::class, 'view'], $collector->actionOf($trail[1]));
    }

    public function testTheActionOfACrumbIsForgottenOnReset(): void
    {
        $collector = $this->collector();
        $trail = $collector->collect([CatalogController::class, 'edit'], $this->attributesOf([CatalogController::class, 'edit']));

        $collector->reset();

        self::assertNull($collector->actionOf($trail[0]));
    }

    public function testAnAncestorWithoutARouteTakesTheRouteOfItsActionAndItsPlaceholders(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $trail = $collector->collect([InferredRouteController::class, 'edit'], $this->attributesOf([InferredRouteController::class, 'edit']));

        self::assertSame(['inferred_index', 'inferred_view', null], array_map(static fn (Breadcrumb $crumb): ?string => $crumb->route, $trail));
        self::assertSame([[], ['slug'], []], array_map(static fn (Breadcrumb $crumb): array => $crumb->parameters, $trail));
    }

    public function testAnInferredAncestorKeepsEverythingElseItDeclares(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'index'])]);

        self::assertSame('Products', $trail[0]->label);
        self::assertFalse($trail[0]->translationDomain);
        self::assertNull($trail[0]->parent);
    }

    public function testAnAncestorWithParametersButNoRouteKeepsItsParameters(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'published'])]);

        self::assertSame('inferred_published', $trail[0]->route);
        self::assertSame(['state' => 'published'], $trail[0]->parameters);
    }

    public function testOnlyTheLastCrumbOfAnAncestorTakesItsRoute(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'section'])]);

        self::assertNull($trail[0]->route);
        self::assertSame('inferred_section', $trail[1]->route);
    }

    public function testAClassLevelCrumbTakesTheRouteOfTheInvokableItBelongsTo(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: InferredInvokableController::class)]);

        self::assertSame('inferred_invokable', $trail[0]->route);
    }

    public function testAnInferredAncestorInheritsOnlyTheRequiredPlaceholders(): void
    {
        $routes = new RouteCollection();
        $routes->add('paginated_view', new Route('/products/{slug}/{page}', ['_controller' => [InferredRouteController::class, 'view'], 'page' => 1]));
        $collector = new ParentCrumbCollector($this->routerWith($routes));

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'view'])]);

        self::assertSame('paginated_view', $trail[1]->route);
        self::assertSame(['slug'], $trail[1]->parameters);
    }

    public function testAParameterTheRequestContextHoldsIsAcceptedByTheChecker(): void
    {
        $routes = new RouteCollection();
        $routes->add('localized_index', new Route('/{_locale}/products', ['_controller' => [InferredRouteController::class, 'index']]));
        $router = $this->routerWith($routes);
        $router->method('getContext')->willReturn(new RequestContext()->setParameter('_locale', 'fr'));
        $collector = new ParentCrumbCollector($router, checker: new ParentCrumbChecker());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: 'localized_index')], []);

        self::assertSame(['_locale'], $trail[0]->parameters);
    }

    public function testAnAncestorWithAnExplicitRouteKeepsIt(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'explicit'])]);

        self::assertSame('explicit_route', $trail[0]->route);
        self::assertSame([], $trail[0]->parameters);
    }

    public function testAnAncestorWhoseActionHasNoRouteGetsNone(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter(), checker: new ParentCrumbChecker());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'unrouted'])]);

        self::assertNull($trail[0]->route);
    }

    public function testAnAncestorWhoseActionHasSeveralRoutesGetsNoneWithoutAChecker(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'shared'])]);

        self::assertNull($trail[0]->route);
    }

    public function testAnAncestorWhoseActionHasSeveralRoutesIsRejectedByTheChecker(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter(), checker: new ParentCrumbChecker());

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(\sprintf('The breadcrumb "Shared" of "%s::shared" has no route, and its action has several: "shared_a", "shared_b". Set its "route" option.', InferredRouteController::class));

        $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'shared'])]);
    }

    public function testAParentNamedByARouteGivesThatRouteToItsCrumb(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter(), checker: new ParentCrumbChecker());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: 'shared_b')], ['page' => 2]);

        self::assertSame('shared_b', $trail[0]->route);
        self::assertSame(['page'], $trail[0]->parameters);
    }

    public function testTwoChildrenNamingTheSameParentByDifferentRoutesGetTheirOwnRoute(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter());

        $first = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: 'shared_a')]);
        $second = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: 'shared_b')]);

        self::assertSame('shared_a', $first[0]->route);
        self::assertSame('shared_b', $second[0]->route);
    }

    public function testALocalizedAncestorTakesItsCanonicalRoute(): void
    {
        $routes = new RouteCollection();
        foreach (['en' => '/products', 'fr' => '/produits'] as $locale => $path) {
            $routes->add('localized_index.'.$locale, new Route($path, ['_controller' => InferredInvokableController::class, '_canonical_route' => 'localized_index', '_locale' => $locale]));
        }
        $router = $this->createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routes);
        $collector = new ParentCrumbCollector($router, checker: new ParentCrumbChecker());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: InferredInvokableController::class)]);

        self::assertSame('localized_index', $trail[0]->route);
    }

    public function testTheInferredRouteIsReadFromTheCachedRouteMap(): void
    {
        $cache = new ArrayAdapter();
        $leaf = [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'view'])];
        new ParentCrumbCollector($this->inferredRouter(), $cache)->collect(static fn (): null => null, $leaf);

        $router = $this->createMock(RouterInterface::class);
        $router->expects(self::never())->method('getRouteCollection');

        $trail = new ParentCrumbCollector($router, $cache)->collect(static fn (): null => null, $leaf);

        self::assertSame(['inferred_index', 'inferred_view'], [$trail[0]->route, $trail[1]->route]);
        self::assertSame(['slug'], $trail[1]->parameters);
    }

    public function testAnInferredAncestorNeedingAParameterTheCurrentRouteLacksIsRejectedByTheChecker(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter(), checker: new ParentCrumbChecker());

        $this->expectException(LogicException::class);
        $this->expectExceptionMessageMatches(\sprintf('/^The breadcrumb "\{name:product\}" of "%s::view" links to the route "inferred_view", which needs "slug", but the route of "\{closure:[^"]+\}" has no such parameter\. Set its "route" and "parameters" options\.$/', preg_quote(InferredRouteController::class, '/')));

        $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'view'])], ['id' => 42]);
    }

    public function testAnInferredAncestorMayLeaveOutAParameterWithADefault(): void
    {
        $collector = new ParentCrumbCollector($this->inferredRouter(), checker: new ParentCrumbChecker());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: InferredInvokableController::class)]);

        self::assertSame('inferred_invokable', $trail[0]->route);
    }

    public function testAnAncestorWithExplicitParametersIsNotCheckedForMissingOnes(): void
    {
        $routes = new RouteCollection();
        $routes->add('needs_slug', new Route('/{slug}', ['_controller' => [InferredRouteController::class, 'published']]));
        $router = $this->createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routes);
        $collector = new ParentCrumbCollector($router, checker: new ParentCrumbChecker());

        $trail = $collector->collect(static fn (): null => null, [new Breadcrumb('leaf', parent: [InferredRouteController::class, 'published'])]);

        self::assertSame('needs_slug', $trail[0]->route);
    }

    public function testAnAncestorReadingAnArgumentItsOwnActionLacksIsNotCheckedWithoutAChecker(): void
    {
        $leaf = [new Breadcrumb('leaf', parent: ArgumentlessNameController::class)];

        $trail = $this->collector()->collect(static fn (): null => null, $leaf);

        self::assertSame(['{name:product}', 'leaf'], self::labelsOf($trail));
    }

    /**
     * @return list<string>
     */
    private function labels(mixed $controller): array
    {
        return self::labelsOf($this->collector()->collect($controller, $this->attributesOf($controller)));
    }

    /**
     * @return list<Breadcrumb>
     */
    private function attributesOf(mixed $controller): array
    {
        if (\is_string($controller)) {
            $controller = explode('::', $controller, 2);
        }
        // An instance method is only callable on an instance.
        if (\is_array($controller) && \is_string($controller[0])) {
            $controller[0] = new $controller[0]();
        }

        return new ControllerEvent($this->createStub(HttpKernelInterface::class), $controller, new Request(), HttpKernelInterface::MAIN_REQUEST)->getAttributes(Breadcrumb::class);
    }

    /**
     * @param list<Breadcrumb> $crumbs
     *
     * @return list<string>
     */
    private static function labelsOf(array $crumbs): array
    {
        return array_map(static fn (Breadcrumb $crumb): string => $crumb->label, $crumbs);
    }

    private function collector(): ParentCrumbCollector
    {
        return new ParentCrumbCollector($this->router());
    }

    /**
     * @param array<string, mixed> $controllers
     */
    private function router(array $controllers = []): RouterInterface
    {
        $controllers += [
            'catalog_index' => [CatalogController::class, 'index'],
            'catalog_view' => [CatalogController::class, 'view'],
            'catalog_edit' => CatalogController::class.'::edit',
            'product_view' => ProductViewController::class,
        ];

        $routes = new RouteCollection();
        foreach ($controllers as $name => $controller) {
            $routes->add($name, new Route('/'.$name, ['_controller' => $controller]));
        }

        $router = $this->createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routes);

        return $router;
    }

    private function inferredRouter(): RouterInterface
    {
        $routes = new RouteCollection();
        $routes->add('inferred_index', new Route('/inferred', ['_controller' => [InferredRouteController::class, 'index']]));
        $routes->add('inferred_view', new Route('/inferred/{slug}', ['_controller' => [InferredRouteController::class, 'view']]));
        $routes->add('inferred_edit', new Route('/inferred/{slug}/edit', ['_controller' => [InferredRouteController::class, 'edit']]));
        $routes->add('inferred_published', new Route('/published', ['_controller' => [InferredRouteController::class, 'published']]));
        $routes->add('inferred_section', new Route('/section', ['_controller' => [InferredRouteController::class, 'section']]));
        $routes->add('shared_a', new Route('/a', ['_controller' => [InferredRouteController::class, 'shared']]));
        $routes->add('shared_b', new Route('/b/{page}', ['_controller' => [InferredRouteController::class, 'shared']]));
        $routes->add('explicit', new Route('/explicit', ['_controller' => [InferredRouteController::class, 'explicit']]));
        $routes->add('inferred_invokable', new Route('/invokable/{page}', ['_controller' => InferredInvokableController::class, 'page' => 1]));

        return $this->routerWith($routes);
    }

    private function routerWith(RouteCollection $routes): RouterInterface&Stub
    {
        $router = $this->createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routes);

        return $router;
    }
}
