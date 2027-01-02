<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\UX\DesignTokens\EventListener\RefreshStylesheetListener;

return static function (ContainerConfigurator $container): void {
    $container->services()
        ->set('.ux_design_tokens.refresh_stylesheet_listener', RefreshStylesheetListener::class)
            ->args([
                service('.ux_design_tokens.stylesheet_cache'),
            ])
            // After the AssetMapper dev server (35), which serves assets on its own, and before the router (32)
            ->tag('kernel.event_listener', [
                'event' => KernelEvents::REQUEST,
                'method' => '__invoke',
                'priority' => 33,
            ])
    ;
};
