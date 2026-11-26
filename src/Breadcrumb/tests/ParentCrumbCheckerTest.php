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
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;
use Symfony\UX\Breadcrumb\Exception\LogicException;
use Symfony\UX\Breadcrumb\ParentCrumbChecker;

#[CoversClass(ParentCrumbChecker::class)]
final class ParentCrumbCheckerTest extends TestCase
{
    public function testAPlaceholderReadingAnArgumentTheActionHasIsAccepted(): void
    {
        $checker = new ParentCrumbChecker();
        $ancestor = new Breadcrumb('{name:product}');

        $this->expectNotToPerformAssertions();

        $checker->check($ancestor, 'App\ProductController', 'App\ProductController::view()', ['product'], []);
    }

    public function testAPlaceholderReadingAnArgumentTheActionLacksIsRejected(): void
    {
        $checker = new ParentCrumbChecker();
        $ancestor = new Breadcrumb('{name:product}');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The breadcrumb "{name:product}" of "App\ProductController" reads the argument "$product", which "App\ProductController::view()" does not have.');

        $checker->check($ancestor, 'App\ProductController', 'App\ProductController::view()', ['slug'], ['product' => 'blue-sneakers']);
    }

    public function testABarePlaceholderMayReadARouteParameter(): void
    {
        $checker = new ParentCrumbChecker();
        $ancestor = new Breadcrumb('{slug}');

        $this->expectNotToPerformAssertions();

        $checker->check($ancestor, 'App\ProductController', 'App\ProductController::view()', [], ['slug' => 'blue-sneakers']);
    }

    public function testABarePlaceholderReadingNothingIsRejected(): void
    {
        $checker = new ParentCrumbChecker();
        $ancestor = new Breadcrumb('{slug}');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The breadcrumb "{slug}" of "App\ProductController" reads "{slug}", which is neither an argument of "App\ProductController::view()" nor a parameter of the current route.');

        $checker->check($ancestor, 'App\ProductController', 'App\ProductController::view()', ['product'], ['id' => 42]);
    }

    public function testALiteralLabelIsNotChecked(): void
    {
        $checker = new ParentCrumbChecker();
        $ancestor = new Breadcrumb('{slug}', translationDomain: false);

        $this->expectNotToPerformAssertions();

        $checker->check($ancestor, 'App\ProductController', 'App\ProductController::view()', [], []);
    }

    public function testAnInferredRouteWhoseParametersTheCurrentRouteHasIsAccepted(): void
    {
        $checker = new ParentCrumbChecker();
        $ancestor = new Breadcrumb('Product', route: 'product_view', parameters: ['slug']);

        $this->expectNotToPerformAssertions();

        $checker->checkRouteParameters($ancestor, 'App\ProductController::view', 'App\ReviewController::__invoke()', ['slug'], ['slug' => 'blue-sneakers', 'id' => 42]);
    }

    public function testAnInferredRouteNeedingAParameterTheCurrentRouteLacksIsRejected(): void
    {
        $checker = new ParentCrumbChecker();
        $ancestor = new Breadcrumb('Product', route: 'product_view', parameters: ['slug']);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The breadcrumb "Product" of "App\ProductController::view" links to the route "product_view", which needs "slug", but the route of "App\ReviewController::__invoke()" has no such parameter. Set its "route" and "parameters" options.');

        $checker->checkRouteParameters($ancestor, 'App\ProductController::view', 'App\ReviewController::__invoke()', ['slug'], ['id' => 42]);
    }

    public function testASingleRouteIsAccepted(): void
    {
        $checker = new ParentCrumbChecker();

        $this->expectNotToPerformAssertions();

        $checker->checkRoutes(new Breadcrumb('Products'), 'App\ProductController::index', ['product_index']);
    }

    public function testNoRouteIsAccepted(): void
    {
        $checker = new ParentCrumbChecker();

        $this->expectNotToPerformAssertions();

        $checker->checkRoutes(new Breadcrumb('Products'), 'App\ProductController::index', []);
    }

    public function testSeveralRoutesAreRejected(): void
    {
        $checker = new ParentCrumbChecker();

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The breadcrumb "Products" of "App\ProductController::index" has no route, and its action has several: "product_index", "product_list". Set its "route" option.');

        $checker->checkRoutes(new Breadcrumb('Products'), 'App\ProductController::index', ['product_index', 'product_list']);
    }
}
