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
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('with_actions_named_like_mutators')]
final class WithActionsNamedLikeMutators
{
    use DefaultActionTrait;

    #[LiveProp(writable: true, url: true)]
    public array $categories = [];

    #[LiveProp(writable: true, url: true)]
    public string $price = '';

    #[LiveProp(writable: true, url: true)]
    public string $rate = '';

    #[LiveProp(writable: true, url: true)]
    public array $tags = [];

    #[LiveProp(writable: true, url: true)]
    public string $discount = '';

    #[LiveProp(writable: true, modifier: 'modifyCost')]
    public string $cost = '';

    #[LiveProp]
    public int $score = 0;

    public array $calledActions = [];

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function addCategory(#[LiveArg] string $category): void
    {
        $this->calledActions[] = __FUNCTION__;
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function removeCategory(#[LiveArg] string $category): void
    {
        $this->calledActions[] = __FUNCTION__;
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function setPrice(#[LiveArg] string $price): void
    {
        $this->calledActions[] = __FUNCTION__;
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function rate(#[LiveArg] string $rate): void
    {
        $this->calledActions[] = __FUNCTION__;
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function addTAG(#[LiveArg] string $tag): void
    {
        $this->calledActions[] = __FUNCTION__;
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function removeTAG(#[LiveArg] string $tag): void
    {
        $this->calledActions[] = __FUNCTION__;
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function setDISCOUNT(#[LiveArg] string $discount): void
    {
        $this->calledActions[] = __FUNCTION__;
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function setCost(#[LiveArg] string $cost): void
    {
        $this->calledActions[] = __FUNCTION__;
    }

    #[LiveAction]
    #[IsGranted('ROLE_ADMIN')]
    public function getScore(): int
    {
        $this->calledActions[] = __FUNCTION__;

        return 50;
    }

    public function modifyCost(LiveProp $prop): LiveProp
    {
        return $prop;
    }
}
