<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Breadcrumb\Tests\Fixtures\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;
use Symfony\UX\Breadcrumb\Tests\Fixtures\Product;

final class InferredRouteController
{
    #[Breadcrumb('Products', translationDomain: false)]
    public function index(): Response
    {
        return new Response('index');
    }

    #[Breadcrumb('{name:product}', parent: [self::class, 'index'])]
    public function view(Product $product): Response
    {
        return new Response($product->name);
    }

    #[Breadcrumb('Edit', translationDomain: false, parent: [self::class, 'view'])]
    public function edit(Product $product): Response
    {
        return new Response($product->name);
    }

    #[Breadcrumb('Published', translationDomain: false, parameters: ['state' => 'published'])]
    public function published(): Response
    {
        return new Response('published');
    }

    #[Breadcrumb('Section', translationDomain: false)]
    #[Breadcrumb('Page', translationDomain: false)]
    public function section(): Response
    {
        return new Response('section');
    }

    #[Breadcrumb('Shared', translationDomain: false)]
    public function shared(): Response
    {
        return new Response('shared');
    }

    #[Breadcrumb('{name:product}', route: 'inferred_reviews', parameters: ['slug'])]
    public function reviews(Product $product, Request $request): Response
    {
        return new Response($product->name);
    }

    #[Breadcrumb('Explicit', route: 'explicit_route', translationDomain: false)]
    public function explicit(): Response
    {
        return new Response('explicit');
    }

    #[Breadcrumb('Unrouted', translationDomain: false)]
    public function unrouted(): Response
    {
        return new Response('unrouted');
    }
}
