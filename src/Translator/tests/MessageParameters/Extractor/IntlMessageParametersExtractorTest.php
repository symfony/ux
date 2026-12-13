<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Translator\Tests\MessageParameters;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\UX\Translator\MessageParameters\Extractor\IntlMessageParametersExtractor;

class IntlMessageParametersExtractorTest extends TestCase
{
    #[DataProvider('provideExtract')]
    public function testExtract(string $message, array $expectedParameters): void
    {
        $intlMessageParametersExtractor = new IntlMessageParametersExtractor();

        static::assertEquals($expectedParameters, $intlMessageParametersExtractor->extract($message));
    }

    public function testExtractTheSameMessageTwice(): void
    {
        $intlMessageParametersExtractor = new IntlMessageParametersExtractor();

        $expected = [
            'count' => ['type' => 'number'],
            'name' => ['type' => 'string'],
        ];

        static::assertEquals($expected, $intlMessageParametersExtractor->extract('{count, plural, other {# for {name}}}'));
        static::assertEquals($expected, $intlMessageParametersExtractor->extract('{count, plural, other {# for {name}}}'));
        static::assertEquals(['what' => ['type' => 'string']], $intlMessageParametersExtractor->extract('Symfony is {what}!'));
    }

    public function testExtractAnInvalidMessageTwice(): void
    {
        $intlMessageParametersExtractor = new IntlMessageParametersExtractor();

        for ($attempt = 0; $attempt < 2; ++$attempt) {
            try {
                $intlMessageParametersExtractor->extract('{count, plural, one {#}');
                static::fail('An invalid Intl message should not be extracted.');
            } catch (\InvalidArgumentException $e) {
                static::assertSame('The message "{count, plural, one {#}" is not a valid Intl message.', $e->getMessage());
            }
        }
    }

    public static function provideExtract()
    {
        yield [
            'Symfony is great!',
            [],
        ];

        yield [
            'Symfony is {what}!',
            ['what' => ['type' => 'string']],
        ];

        yield [
            '{0} is {1}!',
            [
                '0' => ['type' => 'string'],
                '1' => ['type' => 'string'],
            ],
        ];

        yield [
            '{count, plural, one {{count} item} other {{count} items}}',
            ['count' => ['type' => 'number']],
        ];

        yield [
            '{expires, date, short} ({expires})',
            ['expires' => ['type' => 'date']],
        ];

        yield [
            '{expires} ({expires, date, short})',
            ['expires' => ['type' => 'date']],
        ];

        yield [
            '{plan, select, free {The {plan} plan} other {A paid plan}}',
            ['plan' => ['type' => 'string', 'values' => ['free', 'other']]],
        ];

        yield [
            '{framework} is {what}!',
            [
                'framework' => ['type' => 'string'],
                'what' => ['type' => 'string'],
            ],
        ];

        yield [
            'I have {numCats, number} cats.',
            ['numCats' => ['type' => 'number']],
        ];

        yield [
            'Almost {pctBlack, number, ::percent} of my cats are black.',
            ['pctBlack' => ['type' => 'number']],
        ];

        yield [
            'The price of this bagel is {num, number, ::sign-always compact-short currency/GBP}',
            ['num' => ['type' => 'number']],
        ];

        yield [
            'Coupon expires at {expires, time, short}',
            ['expires' => ['type' => 'date']],
        ];

        yield [
            <<<TXT
                {gender, select,
                    male {He}
                    female {She}
                    other {They}
                } will respond shortly.
                TXT,
            [
                'gender' => ['type' => 'string', 'values' => ['male', 'female', 'other']],
            ],
        ];

        yield [
            <<<TXT
                {taxableArea, select,
                    yes {An additional {taxRate, number, percent} tax will be collected.}
                    other {No taxes apply.}
                }
                TXT,
            [
                'taxableArea' => ['type' => 'string', 'values' => ['yes', 'other']],
                'taxRate' => ['type' => 'number'],
            ],
        ];

        yield [
            <<<TXT
                {gender_of_host, select,
                    female {{num_guests, plural, offset:1
                        =0    {{host} does not give a party.}
                        =1    {{host} invites {guest} to her party.}
                        =2    {{host} invites {guest} and one other person to her party.}
                        other {{host} invites {guest} and # other people to her party.}
                    }}
                    male {{num_guests, plural, offset:1
                        =0    {{host} does not give a party.}
                        =1    {{host} invites {guest} to his party.}
                        =2    {{host} invites {guest} and one other person to his party.}
                        other {{host} invites {guest} and # other people to his party.}
                    }}
                    other {{num_guests, plural, offset:1
                        =0    {{host} does not give a party.}
                        =1    {{host} invites {guest} to their party.}
                        =2    {{host} invites {guest} and one other person to their party.}
                        other {{host} invites {guest} and # other people to their party.}
                    }}
                }
                TXT,
            [
                'gender_of_host' => ['type' => 'string', 'values' => ['female', 'male', 'other']],
                'num_guests' => ['type' => 'number'],
                'host' => ['type' => 'string'],
                'guest' => ['type' => 'string'],
            ],
        ];
    }
}
