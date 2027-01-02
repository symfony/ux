<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Turbo\Request;

use Symfony\Component\HttpKernel\Event\ResponseEvent;

/**
 * Adds the "Vary: Turbo-Frame" header to the responses built from the Turbo Frame of the request.
 *
 * @internal
 */
final class VaryListener
{
    public function __invoke(ResponseEvent $event): void
    {
        if ($event->getRequest()->attributes->get('_vary_by_turbo_frame')) {
            $event->getResponse()->setVary('Turbo-Frame', false);
        }
    }
}
