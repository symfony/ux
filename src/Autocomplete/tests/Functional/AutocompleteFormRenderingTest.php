<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\CategoryFactory;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\IngredientFactory;
use Zenstruck\Browser\Test\HasBrowser;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

// tests CategoryAutocompleteType
class AutocompleteFormRenderingTest extends KernelTestCase
{
    use Factories;
    use HasBrowser;
    use ResetDatabase;

    public function testFieldsRenderWithStimulusController(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test-form')
            ->assertElementAttributeContains('#product_category', 'data-controller', 'custom-autocomplete symfony--ux-autocomplete--autocomplete')
            ->assertElementAttributeContains('#product_category', 'data-symfony--ux-autocomplete--autocomplete-url-value', '/test/autocomplete/category_autocomplete_type?extra_options=')
            ->assertElementAttributeContains('#product_category', 'data-symfony--ux-autocomplete--autocomplete-min-characters-value', '2')
            ->assertElementAttributeContains('#product_category', 'data-symfony--ux-autocomplete--autocomplete-max-results-value', '25')
            ->assertElementAttributeContains('#product_category', 'data-symfony--ux-autocomplete--autocomplete-max-options-value', '60')

            ->assertElementAttributeContains('#product_portionSize', 'data-controller', 'symfony--ux-autocomplete--autocomplete')
            ->assertElementAttributeContains('#product_tags', 'data-controller', 'symfony--ux-autocomplete--autocomplete')
            ->assertElementAttributeContains('#product_tags', 'data-symfony--ux-autocomplete--autocomplete-tom-select-options-value', 'createOnBlur')

            ->assertElementAttributeContains('#product_portionSizeResetOnFocus', 'data-controller', 'symfony--ux-autocomplete--autocomplete')
            ->assertElementAttributeContains('#product_portionSizeResetOnFocus', 'data-symfony--ux-autocomplete--autocomplete-reset-on-focus-value', '')
        ;
    }

    public function testCategoryFieldSubmitsCorrectly(): void
    {
        $firstCat = CategoryFactory::createOne(['name' => 'First cat']);
        CategoryFactory::createOne(['name' => 'in space']);
        CategoryFactory::createOne(['name' => 'ate pizza']);
        $fooCat = CategoryFactory::createOne(['name' => 'I contain "foo" which CategoryAutocompleteType uses its query_builder option.']);

        $this->browser()
            ->throwExceptions()
            ->get('/test-form')
            // the field renders empty (but the placeholder is there)
            ->assertElementCount('#product_category option', 1)
            ->assertNotContains('First cat')

            ->post('/test-form', [
                'body' => [
                    'product' => ['category' => (string) $firstCat->getId()],
                ],
            ])
            // the option does NOT match something returned by query_builder
            // so ONLY the placeholder shows up
            ->assertElementCount('#product_category option', 1)
            ->assertNotContains('First cat')
            ->post('/test-form', [
                'body' => [
                    'product' => ['category' => (string) $fooCat->getId()],
                ],
            ])
            // the one option + placeholder now shows up
            ->assertElementCount('#product_category option', 2)
            ->assertContains('which CategoryAutocompleteType uses')
        ;
    }

    public function testProperlyLoadsChoicesWithIdValueObjects(): void
    {
        $ingredient1 = IngredientFactory::createOne(['name' => 'Flour']);
        $ingredient2 = IngredientFactory::createOne(['name' => 'Sugar']);

        $this->browser()
            ->throwExceptions()
            ->get('/test-form')
            ->assertElementCount('#product_ingredients option', 0)
            ->assertNotContains('Flour')
            ->assertNotContains('Sugar')
            ->post('/test-form', [
                'body' => [
                    'product' => [
                        'ingredients' => [
                            (string) $ingredient1->getId(),
                            (string) $ingredient2->getId(),
                        ],
                    ],
                ],
            ])
            // assert that selected options are not lost
            ->assertElementCount('#product_ingredients option', 2)
            ->assertContains('Flour')
            ->assertContains('Sugar')
        ;
    }

    public function testMultipleDoesNotFailWithoutSelectedChoices(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test-form')
            ->assertElementCount('#product_ingredients option', 0)
            ->assertNotContains('Flour')
            ->assertNotContains('Sugar')
            ->post('/test-form', [
                'body' => [
                    'product' => [
                        'ingredients' => [
                            'autocomplete' => [],
                        ],
                    ],
                ],
            ])
            ->assertElementCount('#product_ingredients option', 0)
        ;
    }

    public function testItUsesPassedExtraOptions(): void
    {
        $ingredient1 = IngredientFactory::createOne(['name' => 'Flour']);
        $ingredient2 = IngredientFactory::createOne(['name' => 'Sugar']);
        $ingredient3 = IngredientFactory::createOne(['name' => 'Modified Flour']);

        $this->browser()
            ->throwExceptions()
            ->get('/test-form')
            ->assertElementCount('#product_ingredients option', 0)
            ->assertNotContains('Flour')
            ->assertNotContains('Sugar')
            ->assertNotContains('Modified Flour')
            // request all three ingredients
            ->post('/test-form', [
                'body' => [
                    'product' => [
                        'ingredients' => [
                            (string) $ingredient1->getId(),
                            (string) $ingredient2->getId(),
                            (string) $ingredient3->getId(),
                        ],
                    ],
                ],
            ])
            // assert that "Modified Flour" is not included
            ->assertElementCount('#product_ingredients option', 2)
            ->assertContains('Flour')
            ->assertContains('Sugar')
            ->assertNotContains('Modified Flour')
        ;
    }

    public function testItReturnsErrorWhenSendingMalformedExtraOptions(): void
    {
        $extraOptionsWithoutChecksum = $this->encodeData(['foo' => 'bar']);
        $extraOptionsWithInvalidChecksum = $this->encodeData(['foo' => 'bar', '@checksum' => 'invalid']);
        $extraOptionsWithValidChecksum = $this->encodeData(['foo' => 'bar', '@checksum' => 'uS8w5hHFQ+Bzoni7lp6yTr96Z+4F1hal9TLWkyt74bc=']);

        $this->browser()
            ->post(\sprintf('/test/autocomplete/category_autocomplete_type?extra_options=%s', $extraOptionsWithoutChecksum))
            ->assertStatus(400)
            ->post(\sprintf('/test/autocomplete/category_autocomplete_type?extra_options=%s', $extraOptionsWithInvalidChecksum))
            ->assertStatus(400)
            ->post(\sprintf('/test/autocomplete/category_autocomplete_type?extra_options=%s', $extraOptionsWithValidChecksum))
            ->assertStatus(200)
        ;
    }

    public function testItReturnsErrorWhenSendingTheExtraOptionsOfAnotherField(): void
    {
        $browser = $this->browser()
            ->throwExceptions()
            ->get('/test-form');

        $categoryUrl = $browser->crawler()->filter('#product_category')->attr('data-symfony--ux-autocomplete--autocomplete-url-value');
        $ingredientsUrl = $browser->crawler()->filter('#product_ingredients')->attr('data-symfony--ux-autocomplete--autocomplete-url-value');
        parse_str(parse_url($categoryUrl, \PHP_URL_QUERY), $categoryQuery);

        $browser
            ->get($categoryUrl)
            ->assertStatus(200)
            ->get($ingredientsUrl)
            ->assertStatus(200)
        ;

        $this->browser()
            ->get('/test/autocomplete/ingredient_autocomplete_type?'.http_build_query(['extra_options' => $categoryQuery['extra_options']]))
            ->assertStatus(400)
        ;
    }

    public function testItReturnsErrorWhenExtraOptionsAreNotAnObject(): void
    {
        $notBase64 = '!!!';
        $notJson = base64_encode('{not json');
        $jsonScalar = $this->encodeData(1);
        $checksumNotAString = $this->encodeData(['@checksum' => []]);

        $this->browser()
            ->post(\sprintf('/test/autocomplete/category_autocomplete_type?extra_options=%s', $notBase64))
            ->assertStatus(400)
            ->post(\sprintf('/test/autocomplete/category_autocomplete_type?extra_options=%s', $notJson))
            ->assertStatus(400)
            ->post(\sprintf('/test/autocomplete/category_autocomplete_type?extra_options=%s', $jsonScalar))
            ->assertStatus(400)
            ->post(\sprintf('/test/autocomplete/category_autocomplete_type?extra_options=%s', $checksumNotAString))
            ->assertStatus(400)
        ;
    }

    private function encodeData(mixed $data): string
    {
        return base64_encode(json_encode($data));
    }
}
