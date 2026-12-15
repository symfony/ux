<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Tests\Unit\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\UX\Autocomplete\AutocompleterRegistry;
use Symfony\UX\Autocomplete\DependencyInjection\AutocompleteFormTypePass;
use Symfony\UX\Autocomplete\Tests\Fixtures\Autocompleter\CustomProductAutocompleter;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\AlternateRouteAutocompleteType;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\CategoryAutocompleteType;

class AutocompleteFormTypePassTest extends TestCase
{
    public function testItRegistersTheRouteOfEachField()
    {
        $container = new ContainerBuilder();
        $container->register('ux.autocomplete.autocompleter_registry', AutocompleterRegistry::class);
        $container->register('ux.autocomplete.wrapped_entity_type_autocompleter')->setAbstract(true)->setArguments([null]);
        $container->register(AlternateRouteAutocompleteType::class, AlternateRouteAutocompleteType::class)
            ->addTag('form.type')
            ->addTag(AutocompleteFormTypePass::ENTITY_AUTOCOMPLETE_FIELD_TAG);
        $container->register(CategoryAutocompleteType::class, CategoryAutocompleteType::class)
            ->addTag('form.type')
            ->addTag(AutocompleteFormTypePass::ENTITY_AUTOCOMPLETE_FIELD_TAG);
        $container->register(CustomProductAutocompleter::class, CustomProductAutocompleter::class)
            ->addTag(AutocompleteFormTypePass::ENTITY_AUTOCOMPLETER_TAG, ['alias' => 'custom_product']);

        (new AutocompleteFormTypePass())->process($container);

        $this->assertSame([
            'alternate_route_autocomplete_type' => 'ux_autocomplete_alternate',
            'category_autocomplete_type' => 'ux_entity_autocomplete',
        ], $container->getDefinition('ux.autocomplete.autocompleter_registry')->getArgument(1));
    }
}
