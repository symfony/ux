<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens\EventListener;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\UX\DesignTokens\CacheWarmer\StylesheetCache;

/**
 * Writes the stylesheet again in debug, before the page that imports or links it is rendered.
 *
 * @author Simon André <smn.andre@gmail.com>
 *
 * @internal
 */
final class RefreshStylesheetListener
{
    public function __construct(
        private readonly StylesheetCache $stylesheets,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        if ($event->isMainRequest()) {
            $this->stylesheets->path();
        }
    }
}
