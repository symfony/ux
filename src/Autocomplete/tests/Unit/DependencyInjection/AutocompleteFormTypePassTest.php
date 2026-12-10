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
use Symfony\Component\Form\AbstractType;
use Symfony\UX\Autocomplete\AutocompleterRegistry;
use Symfony\UX\Autocomplete\DependencyInjection\AutocompleteFormTypePass;
use Symfony\UX\Autocomplete\Form\AsEntityAutocompleteField;
use Symfony\UX\Autocomplete\Tests\Fixtures\Autocompleter\InMemoryColorAutocompleter;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\AlternateRouteAutocompleteType;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\CategoryAutocompleteType;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\ColorAutocompleteType;

class AutocompleteFormTypePassTest extends TestCase
{
    public function testItRegistersTheRouteOfEachField(): void
    {
        $container = new ContainerBuilder();
        $container->register('ux.autocomplete.autocompleter_registry', AutocompleterRegistry::class);
        $container->register('ux.autocomplete.wrapped_entity_type_autocompleter')->setAbstract(true)->setArguments([null]);
        $container->register('ux.autocomplete.wrapped_choice_type_autocompleter')->setAbstract(true)->setArguments([null]);
        $container->register(AlternateRouteAutocompleteType::class, AlternateRouteAutocompleteType::class)
            ->addTag('form.type')
            ->addTag(AutocompleteFormTypePass::ENTITY_AUTOCOMPLETE_FIELD_TAG);
        $container->register(CategoryAutocompleteType::class, CategoryAutocompleteType::class)
            ->addTag('form.type')
            ->addTag(AutocompleteFormTypePass::ENTITY_AUTOCOMPLETE_FIELD_TAG);
        $container->register(DeprecatedRouteAliasAutocompleteType::class, DeprecatedRouteAliasAutocompleteType::class)
            ->addTag('form.type')
            ->addTag(AutocompleteFormTypePass::ENTITY_AUTOCOMPLETE_FIELD_TAG);
        $container->register(ColorAutocompleteType::class, ColorAutocompleteType::class)
            ->addTag('form.type')
            ->addTag(AutocompleteFormTypePass::AUTOCOMPLETE_FIELD_TAG);
        $container->register(InMemoryColorAutocompleter::class, InMemoryColorAutocompleter::class)
            ->addTag(AutocompleteFormTypePass::AUTOCOMPLETER_TAG, ['alias' => 'in_memory_colors']);

        new AutocompleteFormTypePass()->process($container);

        $this->assertSame([
            'alternate_route_autocomplete_type' => 'ux_autocomplete_alternate',
            'category_autocomplete_type' => 'ux_autocomplete',
            'deprecated_route_alias_autocomplete_type' => 'ux_autocomplete',
            'color_autocomplete_type' => 'ux_autocomplete',
        ], $container->getDefinition('ux.autocomplete.autocompleter_registry')->getArgument(1));
    }
}

#[AsEntityAutocompleteField(route: 'ux_entity_autocomplete')]
class DeprecatedRouteAliasAutocompleteType extends AbstractType
{
}
