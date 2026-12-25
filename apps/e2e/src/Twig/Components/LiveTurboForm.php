<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Twig\Components;

use App\Form\Type\ProductType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\ComponentWithFormTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class LiveTurboForm
{
    use ComponentWithFormTrait;
    use DefaultActionTrait;

    public bool $isDraftSaved = false;

    public function __construct(
        private FormFactoryInterface $formFactory,
    ) {
    }

    #[LiveAction]
    public function saveDraft(): void
    {
        $this->submitForm();
        $this->isDraftSaved = true;
    }

    protected function instantiateForm(): FormInterface
    {
        return $this->formFactory->create(ProductType::class);
    }
}
