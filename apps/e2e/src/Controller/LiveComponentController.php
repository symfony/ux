<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Controller;

use App\Form\Type\ProductType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Turbo\TurboBundle;

#[Route('/ux-live-component', name: 'app_ux_live_component_')]
final class LiveComponentController extends AbstractController
{
    #[Route('/counter', name: 'counter')]
    public function counter(): Response
    {
        return $this->render('ux_live_component/counter.html.twig');
    }

    #[Route('/registration-form', name: 'registration_form')]
    public function registrationForm(): Response
    {
        return $this->render('ux_live_component/registration_form.html.twig');
    }

    #[Route('/fruits/{page?1}', name: 'fruits')]
    public function fruits(int $page): Response
    {
        return $this->render('ux_live_component/fruits.html.twig', [
            'page' => $page,
        ]);
    }

    #[Route('/with-dto', name: 'with_dto')]
    public function withDto(): Response
    {
        return $this->render('ux_live_component/with_dto.html.twig');
    }

    #[Route('/with-dto-collection', name: 'with_dto_collection')]
    public function withDtoCollection(): Response
    {
        return $this->render('ux_live_component/with_dto_collection.html.twig');
    }

    #[Route('/with-dto-and-serializer', name: 'with_dto_and_serializer')]
    public function withDtoAndSerializer(): Response
    {
        return $this->render('ux_live_component/with_dto_and_serializer.html.twig');
    }

    #[Route('/with-dto-and-custom-hydration-methods', name: 'with_dto_and_custom_hydration_methods')]
    public function withDtoAndCustomHydrationMethods(): Response
    {
        return $this->render('ux_live_component/with_dto_and_custom_hydration_methods.html.twig');
    }

    #[Route('/with-dto-and-hydration-extension', name: 'with_dto_and_hydration_extension')]
    public function withDtoAndHydrationExtension(): Response
    {
        return $this->render('ux_live_component/with_dto_and_hydration_extension.html.twig');
    }

    #[Route('/item-list', name: 'item_list')]
    public function itemList(): Response
    {
        return $this->render('ux_live_component/item_list.html.twig');
    }

    #[Route('/with-aliased-live-props', name: 'with_aliased_live_props')]
    public function withAliasedLiveProps(): Response
    {
        return $this->render('ux_live_component/with_aliased_live_props.html.twig');
    }

    #[Route('/with-form-child', name: 'with_form_child')]
    public function withFormChild(): Response
    {
        return $this->render('ux_live_component/with_form_child.html.twig');
    }

    #[Route('/turbo-form', name: 'turbo_form')]
    #[Route('/turbo-form-morph', name: 'turbo_form_morph', defaults: ['morph' => true])]
    public function turboForm(Request $request, bool $morph = false): Response
    {
        // the stateless CSRF protection remembers a double-submit only when a session exists
        $request->getSession()->set('started', true);

        $form = $this->createForm(ProductType::class)->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);

            return $this->render('ux_live_component/turbo_form_saved.html.twig', [
                'name' => $form->get('name')->getData(),
            ]);
        }

        return $this->render('ux_live_component/turbo_form.html.twig', [
            'form' => $form,
            'morph' => $morph,
        ]);
    }

    #[Route('/redirect-to-anchor', name: 'redirect_to_anchor')]
    public function redirectToAnchor(): Response
    {
        return $this->render('ux_live_component/redirect_to_anchor.html.twig');
    }
}
