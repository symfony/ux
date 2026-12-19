<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Unit\Metadata;

use PHPUnit\Framework\TestCase;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\Metadata\LivePropMetadata;

class LivePropMetadataTest extends TestCase
{
    public function testWithModifier(): void
    {
        $liveProp = new LiveProp(modifier: 'modifyProp');
        $livePropMetadata = new LivePropMetadata('propWithModifier', $liveProp, null, false, false, null);

        $component = new class {
            public function modifyProp(LiveProp $liveProp, string $propertyName): LiveProp
            {
                return $liveProp->withFieldName('customField');
            }
        };

        $livePropMetadata = $livePropMetadata->withModifier($component);

        $this->assertEquals('customField', $livePropMetadata->calculateFieldName($component, 'propWithModifier'));
    }

    public function testWithModifierThrowsErrorIfNoMethodExistsInComponent(): void
    {
        $liveProp = new LiveProp(modifier: 'modifyProp');
        $livePropMetadata = new LivePropMetadata('propWithModifier', $liveProp, null, false, false, null);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessageMatches('/Method ".*::modifyProp\(\)" given in LiveProp "modifier" does not exist\./');

        $livePropMetadata->withModifier(new \stdClass());
    }

    public function testWithModifierThrowsAnErrorIfModifierMethodDoesNotReturnLiveProp(): void
    {
        $liveProp = new LiveProp(modifier: 'modifyProp');
        $livePropMetadata = new LivePropMetadata('propWithModifier', $liveProp, null, false, false, null);

        $component = new class {
            public function modifyProp(LiveProp $liveProp, string $propertyName)
            {
                return false;
            }
        };

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessageMatches(\sprintf('/Method ".*::modifyProp\(\)" should return an instance of "%s" \(given: "bool"\)\./', preg_quote(LiveProp::class)));
        $livePropMetadata->withModifier($component);
    }

    public function testLiveActionAccessIsKnownForTheClassItWasComputedOn(): void
    {
        $component = new \stdClass();
        $metadata = new LivePropMetadata('rate', new LiveProp(), null);

        $warmedMetadata = $metadata->withLiveActionAccess(\stdClass::class, true, false, true);

        $this->assertSame(
            [true, false, true],
            [
                $warmedMetadata->isReadByLiveAction($component),
                $warmedMetadata->isWrittenByLiveAction($component, false),
                $warmedMetadata->isWrittenByLiveAction($component, true),
            ]
        );
    }

    public function testLiveActionAccessIsUnknownForAnotherClass(): void
    {
        $component = new \ArrayObject();
        $metadata = new LivePropMetadata('rate', new LiveProp(), null)->withLiveActionAccess(\stdClass::class, true, true, true);

        $access = [
            $metadata->isReadByLiveAction($component),
            $metadata->isWrittenByLiveAction($component, false),
            $metadata->isWrittenByLiveAction($component, true),
        ];

        $this->assertSame([null, null, null], $access);
    }

    public function testLiveActionAccessIsUnknownUntilItIsComputed(): void
    {
        $component = new \stdClass();
        $metadata = new LivePropMetadata('rate', new LiveProp(), null);

        $access = [
            $metadata->isReadByLiveAction($component),
            $metadata->isWrittenByLiveAction($component, false),
            $metadata->isWrittenByLiveAction($component, true),
        ];

        $this->assertSame([null, null, null], $access);
    }
}
