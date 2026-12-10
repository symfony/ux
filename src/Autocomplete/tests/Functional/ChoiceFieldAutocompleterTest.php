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
use Zenstruck\Browser\Test\HasBrowser;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class ChoiceFieldAutocompleterTest extends KernelTestCase
{
    use Factories;
    use HasBrowser;
    use ResetDatabase;

    public function testItReturnsBasicResults(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test/autocomplete/color_autocomplete_type')
            ->assertSuccessful()
            ->assertJsonMatches('length(results)', 5)
            ->assertJsonMatches('results[0].value', 'red')
            ->assertJsonMatches('results[0].text', 'Red')
        ;
    }

    public function testItIsOnlyServedByTheRouteOfItsAttribute(): void
    {
        $this->browser()
            ->get('/alt/test/autocomplete/color_autocomplete_type')
            ->assertStatus(404)
        ;
    }

    public function testItFiltersResults(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test/autocomplete/color_autocomplete_type?query=re')
            ->assertSuccessful()
            ->assertJsonMatches('length(results)', 2)
            ->assertJsonMatches('results[0].value', 'red')
            ->assertJsonMatches('results[0].text', 'Red')
            ->assertJsonMatches('results[1].value', 'green')
            ->assertJsonMatches('results[1].text', 'Green')
        ;
    }

    public function testItUsesTheChoiceLabels(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test/autocomplete/color_with_choice_label_autocomplete_type')
            ->assertSuccessful()
            ->assertJsonMatches('results[*].text', ['Red', 'Green'])
            ->get('/test/autocomplete/color_with_choice_label_autocomplete_type?query=gre')
            ->assertSuccessful()
            ->assertJsonMatches('results[*].value', ['green'])
            ->get('/test/autocomplete/color_with_choice_label_autocomplete_type?query=ff0000')
            ->assertSuccessful()
            ->assertJsonMatches('length(results)', 0)
        ;
    }

    public function testItPaginatesResults(): void
    {
        $this->browser()
            ->throwExceptions()
            // max_results = 5, total = 12
            ->get('/test/autocomplete/color_autocomplete_type')
            ->assertSuccessful()
            ->assertJsonMatches('length(results)', 5)
            ->get('/test/autocomplete/color_autocomplete_type?page=2')
            ->assertSuccessful()
            ->assertJsonMatches('length(results)', 5)
            ->get('/test/autocomplete/color_autocomplete_type?page=3')
            ->assertSuccessful()
            ->assertJsonMatches('length(results)', 2)
            ->assertJsonMatches('next_page', null)
        ;
    }

    public function testItListsPreferredChoicesFirst(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test/autocomplete/color_with_preferred_choices_autocomplete_type')
            ->assertSuccessful()
            ->assertJsonMatches('results[*].text', ['Pink', 'Blue', 'Red'])
            ->get('/test/autocomplete/color_with_preferred_choices_autocomplete_type?page=2')
            ->assertSuccessful()
            ->assertJsonMatches('results[*].text', ['Green', 'Yellow', 'Orange'])
            ->assertJsonMatches('next_page', null)
            ->get('/test/autocomplete/color_with_preferred_choices_autocomplete_type?query=n')
            ->assertSuccessful()
            ->assertJsonMatches('results[*].text', ['Pink', 'Green', 'Orange'])
        ;
    }

    public function testItExcludesTheGivenValuesBeforePaginating(): void
    {
        $browser = $this->browser()
            ->throwExceptions()
            // max_results = 5, total = 12, 10 once excluded
            ->get('/test/autocomplete/color_autocomplete_type?'.http_build_query(['excluded' => ['red', 'green']]))
            ->assertSuccessful()
            ->assertJsonMatches('results[*].value', ['blue', 'yellow', 'purple', 'orange', 'pink'])
        ;

        $nextPage = $browser->json()->decoded()['next_page'];
        $this->assertNotNull($nextPage);

        $browser
            ->get($nextPage)
            ->assertSuccessful()
            ->assertJsonMatches('results[*].value', ['brown', 'black', 'white', 'gray', 'cyan'])
            ->assertJsonMatches('next_page', null)
        ;
    }

    public function testItListsPreferredChoicesFirstOnceTheExcludedValuesAreRemoved(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test/autocomplete/color_with_preferred_choices_autocomplete_type?'.http_build_query(['excluded' => ['blue']]))
            ->assertSuccessful()
            ->assertJsonMatches('results[*].text', ['Pink', 'Red', 'Green'])
        ;
    }

    public function testItIsCaseInsensitive(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test/autocomplete/color_autocomplete_type?query=RED')
            ->assertSuccessful()
            ->assertJsonMatches('length(results)', 1)
            ->assertJsonMatches('results[0].value', 'red')
        ;
    }

    public function testItReturnsEmptyResultsForNoMatch(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/test/autocomplete/color_autocomplete_type?query=nonexistent')
            ->assertSuccessful()
            ->assertJsonMatches('length(results)', 0)
            ->assertJsonMatches('next_page', null)
        ;
    }
}
