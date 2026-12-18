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

use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\Attribute\PostHydrate;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('with_secured_hooks')]
#[IsGranted('ROLE_USER')]
final class WithSecuredHooks
{
    use DefaultActionTrait;

    public static array $calls = [];

    #[LiveProp(writable: true, onUpdated: 'onNameUpdated')]
    public string $name = '';

    public function onNameUpdated(): void
    {
        self::$calls[] = 'onUpdated';
    }

    #[PostHydrate]
    public function postHydrate(): void
    {
        self::$calls[] = 'postHydrate';
    }

    #[LiveAction]
    public function save(): void
    {
        self::$calls[] = 'save';
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(): void
    {
        self::$calls[] = 'delete';
    }
}
