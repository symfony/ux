<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Fixtures\Component;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('component_with_documented_url_bound_arrays')]
final class ComponentWithDocumentedUrlBoundArrays
{
    use DefaultActionTrait;

    /** @var int[] */
    #[LiveProp(url: true)]
    public array $ids = [];

    /** @var array<string, true>|null */
    #[LiveProp(url: true)]
    public ?array $flags = null;

    /** @var array<int, string> */
    #[LiveProp(url: true)]
    public array $names = [];

    /** @var array{open: array<string, true>, page: int, search: string|null} */
    #[LiveProp(url: true)]
    public array $state = ['open' => [], 'page' => 1, 'search' => null];
}
