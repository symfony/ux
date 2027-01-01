<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Functional\Util;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadataFactory;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Address;
use Symfony\UX\LiveComponent\Tests\LiveComponentTestHelper;
use Symfony\UX\LiveComponent\Util\RequestPropsExtractor;

class RequestPropsExtractorTest extends KernelTestCase
{
    use LiveComponentTestHelper;

    #[DataProvider('getQueryStringTests')]
    public function testExtractFromQueryString(string $queryString, array $expected, array $attributes = []): void
    {
        $extractor = new RequestPropsExtractor($this->hydrator());

        $request = Request::create('/'.!empty($queryString) ? '?'.$queryString : '');
        $request->attributes->add($attributes);

        /** @var LiveComponentMetadataFactory $metadataFactory */
        $metadataFactory = self::getContainer()->get('ux.live_component.metadata_factory');

        $metadata = $metadataFactory->getMetadata('component_with_url_bound_props');
        $component = $this->getComponent('component_with_url_bound_props');

        $data = $extractor->extract($request, $metadata, $component);

        $this->assertEquals($expected, $data);
    }

    public static function getQueryStringTests(): iterable
    {
        yield from [
            'no query string' => ['', []],
            'empty value for nullable string' => ['stringProp=', ['stringProp' => null]],
            'string value' => ['stringProp=foo', ['stringProp' => 'foo']],
            'empty value for nullable int' => ['intProp=', ['intProp' => null]],
            'int value' => ['intProp=42', ['intProp' => 42]],
            'array value' => ['arrayProp[]=foo&arrayProp[]=bar', ['arrayProp' => ['foo', 'bar']]],
            'array value indexed' => ['arrayProp[1]=foo&arrayProp[0]=bar', ['arrayProp' => [1 => 'foo', 0 => 'bar']]],
            'not bound prop' => ['unboundProp=foo', []],
            'object value' => ['objectProp[address]=foo&objectProp[city]=bar', ['objectProp' => (static function () {
                $address = new Address();
                $address->address = 'foo';
                $address->city = 'bar';

                return $address;
            })(),
            ]],
            'invalid scalar value' => ['stringProp[]=foo&stringProp[]=bar', []],
            'invalid array value' => ['arrayProp=foo', []],
            'invalid object value' => ['objectProp=foo', []],
            'aliased prop' => ['q=foo', ['boundPropWithAlias' => 'foo']],
            'attribute prop' => ['', ['stringProp' => 'foo'], ['stringProp' => 'foo']],
            'attribute aliased prop' => ['', ['boundPropWithAlias' => 'foo'], ['q' => 'foo']],
            'attribute not bound prop' => ['', [], ['unboundProp' => 'foo']],
            'query priority' => ['stringProp=foo', ['stringProp' => 'foo'], ['stringProp' => 'bar']],
            'path priority for props mapped to the path' => ['pathProp=foo', ['pathProp' => 'bar'], ['pathProp' => 'bar']],
            'path priority for aliased props mapped to the path' => ['pathAlias=foo', ['pathPropWithAlias' => 'bar'], ['pathAlias' => 'bar']],
            'query fallback for props mapped to the path' => ['pathProp=foo', ['pathProp' => 'foo']],
        ];
    }

    #[DataProvider('getDocumentedArrayTests')]
    public function testExtractDocumentedArrays(string $queryString, array $expected): void
    {
        $metadata = self::getContainer()->get('ux.live_component.metadata_factory')->getMetadata('component_with_documented_url_bound_arrays');
        $component = $this->getComponent('component_with_documented_url_bound_arrays');

        $data = new RequestPropsExtractor($this->hydrator())->extract(Request::create('/?'.$queryString), $metadata, $component);

        $this->assertSame($expected, $data);
    }

    public static function getDocumentedArrayTests(): iterable
    {
        yield 'list of integers' => ['ids[]=1&ids[]=2', ['ids' => ['1', '2']]];
        yield 'array instead of an integer' => ['ids[0][foo]=1', []];
        yield 'string keys' => ['flags[foo-bar]=1', ['flags' => ['foo-bar' => '1']]];
        yield 'numeric string keys' => ['flags[5]=1', ['flags' => [5 => '1']]];
        yield 'integer keys' => ['names[5]=foo', ['names' => [5 => 'foo']]];
        yield 'string key instead of an integer' => ['names[foo]=bar', []];
        yield 'shape without its empty array and its null' => ['state[page]=2', ['state' => ['page' => '2']]];
        yield 'shape without its default values' => ['state[open][foo]=1', ['state' => ['open' => ['foo' => '1']]]];
        yield 'string instead of an array in a shape' => ['state[open]=1', []];
        yield 'unknown key in a shape' => ['state[page]=2&state[foo]=bar', []];
    }
}
