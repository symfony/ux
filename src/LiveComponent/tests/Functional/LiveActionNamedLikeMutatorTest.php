<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\LiveComponent\Tests\Fixtures\Component\WithActionsNamedLikeMutators;
use Symfony\UX\LiveComponent\Tests\LiveComponentTestHelper;
use Zenstruck\Browser\Test\HasBrowser;

final class LiveActionNamedLikeMutatorTest extends KernelTestCase
{
    use HasBrowser;
    use LiveComponentTestHelper;

    public function testMountDoesNotCallLiveActions(): void
    {
        $component = $this->mountComponent('with_actions_named_like_mutators', [
            'categories' => ['Spam'],
            'price' => '10',
            'rate' => '5',
            'tags' => ['Eggs'],
            'discount' => '20',
            'cost' => '30',
        ])->getComponent();

        $this->assertInstanceOf(WithActionsNamedLikeMutators::class, $component);
        $this->assertSame([], $component->calledActions);
        $this->assertSame(['Spam'], $component->categories);
        $this->assertSame('10', $component->price);
        $this->assertSame('5', $component->rate);
        $this->assertSame(['Eggs'], $component->tags);
        $this->assertSame('20', $component->discount);
        $this->assertSame('30', $component->cost);
    }

    public function testDehydrationDoesNotCallLiveActions(): void
    {
        $mounted = $this->mountComponent('with_actions_named_like_mutators');
        $dehydrated = $this->dehydrateComponent($mounted);

        $this->assertSame([], $mounted->getComponent()->calledActions);
        $this->assertSame(0, $dehydrated->getProps()['score']);
    }

    public function testHydrationDoesNotCallLiveActions(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('with_actions_named_like_mutators'));

        $this->browser()
            ->throwExceptions()
            ->post('/_components/with_actions_named_like_mutators', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                        'updated' => ['categories' => ['Spam'], 'price' => '10', 'rate' => '5', 'tags' => ['Eggs'], 'discount' => '20', 'cost' => '30'],
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertContains('Called actions: []')
            ->assertContains('Categories: Spam')
            ->assertContains('Price: 10')
            ->assertContains('Rate: 5')
            ->assertContains('Tags: Eggs')
            ->assertContains('Discount: 20')
            ->assertContains('Cost: 30')
        ;
    }

    public function testUrlBoundPropsDoNotCallLiveActions(): void
    {
        $this->browser()
            ->throwExceptions()
            ->get('/render-template/render_with_actions_named_like_mutators?categories[]=Spam&price=10&rate=5&tags[]=Eggs&discount=20')
            ->assertSuccessful()
            ->assertContains('Called actions: []')
            ->assertContains('Categories: Spam')
            ->assertContains('Price: 10')
            ->assertContains('Rate: 5')
            ->assertContains('Tags: Eggs')
            ->assertContains('Discount: 20')
        ;
    }
}
