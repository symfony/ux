<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\CalendarLink\Tests\Ics;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;
use Symfony\Component\Uid\Factory\MockUuidFactory;
use Symfony\Component\Uid\Uuid;
use Symfony\UX\CalendarLink\CalendarEvent;
use Symfony\UX\CalendarLink\CalendarRecurrence;
use Symfony\UX\CalendarLink\CalendarReminder;
use Symfony\UX\CalendarLink\Ics\IcsBuilder;

final class IcsBuilderTest extends TestCase
{
    private IcsBuilder $builder;

    protected function setUp(): void
    {
        $this->builder = new IcsBuilder(
            clock: new MockClock(new \DateTimeImmutable('2026-05-14 08:30:00', new \DateTimeZone('UTC'))),
        );
    }

    public function testDtstampUsesTheInjectedClock(): void
    {
        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
        );

        $this->assertStringContainsString("DTSTAMP:20260514T083000Z\r\n", $this->builder->build($event));
    }

    public function testUidIsStableForTheSameEvent(): void
    {
        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
        );

        preg_match('/^UID:(.+)$/m', $this->builder->build($event), $first);
        preg_match('/^UID:(.+)$/m', $this->builder->build($event), $second);

        $this->assertSame($first[1], $second[1]);
    }

    public function testDifferentEventsGetDifferentUids(): void
    {
        $start = new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC'));
        $end = new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC'));

        preg_match('/^UID:(.+)$/m', $this->builder->build(new CalendarEvent('Demo', $start, $end)), $first);
        preg_match('/^UID:(.+)$/m', $this->builder->build(new CalendarEvent('Other', $start, $end)), $second);

        $this->assertNotSame($first[1], $second[1]);
    }

    public function testUidIsDerivedThroughTheInjectedUuidFactory(): void
    {
        // MockUuidFactory::nameBased() throws unless the UID matches the v5 it recomputes,
        // which pins both the namespace and the identity string the UID is derived from.
        $builder = new IcsBuilder(new MockUuidFactory(['66da134f-b0c7-54b1-924b-afa4fbe3f952']));

        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
            location: 'Paris',
        );

        $this->assertStringContainsString("UID:66da134f-b0c7-54b1-924b-afa4fbe3f952\r\n", $builder->build($event));
    }

    public function testExplicitUidTakesPrecedence(): void
    {
        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
            uid: Uuid::fromString('5fc53010-1267-4f8e-bc28-1d7ae55a7c99'),
        );

        $this->assertStringContainsString("UID:5fc53010-1267-4f8e-bc28-1d7ae55a7c99\r\n", $this->builder->build($event));
    }

    public function testMinimalTimedEventStructure(): void
    {
        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString(
            "DTSTART:20260514T090000Z\r\n"
            ."DTEND:20260514T100000Z\r\n"
            ."SUMMARY:Demo\r\n"
            ."END:VEVENT\r\n"
            ."END:VCALENDAR\r\n",
            $ics,
        );
    }

    public function testAllDayEventUsesValueDateAndIncrementsEnd(): void
    {
        $event = new CalendarEvent(
            title: 'Conf',
            start: new \DateTimeImmutable('2026-05-14', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-15', new \DateTimeZone('UTC')),
            allDay: true,
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("DTSTART;VALUE=DATE:20260514\r\n", $ics);
        $this->assertStringContainsString("DTEND;VALUE=DATE:20260516\r\n", $ics);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function regionZoneProvider(): iterable
    {
        yield 'with DST' => ['Europe/Paris'];
        yield 'without DST' => ['Asia/Kolkata'];
    }

    #[DataProvider('regionZoneProvider')]
    public function testTimedEventInRegionZoneUsesTzid(string $timezone): void
    {
        $event = new CalendarEvent(
            title: 'Standup',
            start: new \DateTimeImmutable('2026-07-01 09:00', new \DateTimeZone($timezone)),
            end: new \DateTimeImmutable('2026-07-01 09:30', new \DateTimeZone($timezone)),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("BEGIN:VTIMEZONE\r\nTZID:$timezone\r\n", $ics);
        $this->assertStringContainsString("DTSTART;TZID=$timezone:20260701T090000\r\n", $ics);
        $this->assertStringContainsString("DTEND;TZID=$timezone:20260701T093000\r\n", $ics);
    }

    public function testNamedZoneEmitsVtimezoneWithDstRules(): void
    {
        $event = new CalendarEvent(
            title: 'Standup',
            start: new \DateTimeImmutable('2026-07-01 09:00', new \DateTimeZone('Europe/Paris')),
            end: new \DateTimeImmutable('2026-07-01 09:30', new \DateTimeZone('Europe/Paris')),
            recurrence: CalendarRecurrence::weekly(),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("BEGIN:VTIMEZONE\r\nTZID:Europe/Paris\r\n", $ics);
        $this->assertStringContainsString("BEGIN:DAYLIGHT\r\n", $ics);
        $this->assertStringContainsString("TZOFFSETTO:+0200\r\n", $ics);
        $this->assertStringContainsString("RRULE:FREQ=YEARLY;BYMONTH=3;BYDAY=-1SU\r\n", $ics);
        $this->assertStringContainsString("BEGIN:STANDARD\r\n", $ics);
        $this->assertStringContainsString("TZOFFSETTO:+0100\r\n", $ics);
        $this->assertStringContainsString("RRULE:FREQ=YEARLY;BYMONTH=10;BYDAY=-1SU\r\n", $ics);
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function vtimezoneOnsetProvider(): iterable
    {
        yield 'summer time' => ['2026-07-01 09:00', ['STANDARD 20251026T030000', 'DAYLIGHT 20260329T020000']];
        yield 'winter time' => ['2026-12-01 09:00', ['STANDARD 20261025T030000', 'DAYLIGHT 20260329T020000']];
        yield 'day of the transition' => ['2026-03-29 09:00', ['STANDARD 20251026T030000', 'DAYLIGHT 20260329T020000']];
    }

    /**
     * @param list<string> $expectedOnsets
     */
    #[DataProvider('vtimezoneOnsetProvider')]
    public function testVtimezoneRulesStartBeforeTheEvent(string $start, array $expectedOnsets): void
    {
        $event = new CalendarEvent(
            title: 'Standup',
            start: new \DateTimeImmutable($start, new \DateTimeZone('Europe/Paris')),
            end: new \DateTimeImmutable($start.' +30 minutes', new \DateTimeZone('Europe/Paris')),
        );

        preg_match_all('/BEGIN:(STANDARD|DAYLIGHT)\r\nDTSTART:(\S+)/', $this->builder->build($event), $matches, \PREG_SET_ORDER);

        $this->assertEqualsCanonicalizing($expectedOnsets, array_map(static fn (array $match) => $match[1].' '.$match[2], $matches));
    }

    public function testZoneThatStoppedUsingDstEmitsNonRecurringRules(): void
    {
        // Iran has not changed the clocks since September 2022
        $event = new CalendarEvent(
            title: 'Standup',
            start: new \DateTimeImmutable('2023-06-01 09:00', new \DateTimeZone('Asia/Tehran')),
            end: new \DateTimeImmutable('2023-06-01 09:30', new \DateTimeZone('Asia/Tehran')),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("BEGIN:STANDARD\r\nDTSTART:20220922T000000\r\nTZOFFSETFROM:+0430\r\nTZOFFSETTO:+0330\r\n", $ics);
        $this->assertStringNotContainsString('RRULE', $ics);
    }

    public function testZoneBeforeItsFirstTransitionStartsWithTheCurrentOffset(): void
    {
        // Kazakhstan moved to a single time zone on March 1, 2024
        $event = new CalendarEvent(
            title: 'Standup',
            start: new \DateTimeImmutable('2023-06-01 09:00', new \DateTimeZone('Asia/Almaty')),
            end: new \DateTimeImmutable('2023-06-01 09:30', new \DateTimeZone('Asia/Almaty')),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("BEGIN:STANDARD\r\nDTSTART:20210601T090000\r\nTZOFFSETFROM:+0600\r\nTZOFFSETTO:+0600\r\n", $ics);
        $this->assertStringContainsString("BEGIN:STANDARD\r\nDTSTART:20240301T000000\r\nTZOFFSETFROM:+0600\r\nTZOFFSETTO:+0500\r\n", $ics);
    }

    #[TestWith(['+99999999-07-01 09:00'])]
    #[TestWith(['+292277026596-07-01 09:00'])]
    public function testVtimezoneOfAFarYearUsesTheRulesOfTheLastFourDigitYears(string $date): void
    {
        $start = new \DateTimeImmutable($date, new \DateTimeZone('Europe/Paris'));

        $ics = $this->builder->build(new CalendarEvent(title: 'Standup', start: $start, end: $start->modify('+30 minutes')));

        $this->assertMatchesRegularExpression('/\r\nBEGIN:DAYLIGHT\r\nDTSTART:999\d{5}T\d{6}\r\n/', $ics);
        $this->assertStringContainsString("RRULE:FREQ=YEARLY;BYMONTH=3;BYDAY=-1SU\r\n", $ics);
        $this->assertStringContainsString("RRULE:FREQ=YEARLY;BYMONTH=10;BYDAY=-1SU\r\n", $ics);
    }

    public function testZoneWithoutDstEmitsSingleFixedObservance(): void
    {
        $event = new CalendarEvent(
            title: 'Standup',
            start: new \DateTimeImmutable('2026-07-01 09:00', new \DateTimeZone('Asia/Kolkata')),
            end: new \DateTimeImmutable('2026-07-01 09:30', new \DateTimeZone('Asia/Kolkata')),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("BEGIN:STANDARD\r\n", $ics);
        $this->assertStringContainsString("TZOFFSETFROM:+0530\r\nTZOFFSETTO:+0530\r\n", $ics);
        $this->assertStringNotContainsString('BEGIN:DAYLIGHT', $ics);
        $this->assertStringNotContainsString('RRULE', $ics);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function fixedZoneProvider(): iterable
    {
        yield 'ISO timestamp ending in Z' => ['Z', '20260514T090000Z'];
        yield 'UTC' => [' UTC', '20260514T090000Z'];
        yield 'zero offset' => ['+00:00', '20260514T090000Z'];
        yield 'positive offset' => ['+05:30', '20260514T033000Z'];
        yield 'negative offset' => ['-04:00', '20260514T130000Z'];
        yield 'offset with seconds' => ['+01:23:45', '20260514T073615Z'];
        yield 'GMT abbreviation' => [' GMT', '20260514T090000Z'];
        yield 'standard time abbreviation' => [' EST', '20260514T140000Z'];
        yield 'daylight time abbreviation' => [' EDT', '20260514T130000Z'];
    }

    #[DataProvider('fixedZoneProvider')]
    public function testTimedEventInFixedZoneUsesUtc(string $timezone, string $expectedStart): void
    {
        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14T09:00:00'.$timezone),
            end: new \DateTimeImmutable('2026-05-14T10:00:00'.$timezone),
        );
        $expectedEnd = \DateTimeImmutable::createFromFormat('Ymd\THis\Z', $expectedStart, new \DateTimeZone('UTC'))
            ->modify('+1 hour')
            ->format('Ymd\THis\Z');

        $ics = $this->builder->build($event);

        $this->assertStringNotContainsString('BEGIN:VTIMEZONE', $ics);
        $this->assertStringNotContainsString('TZID', $ics);
        $this->assertStringContainsString("DTSTART:$expectedStart\r\n", $ics);
        $this->assertStringContainsString("DTEND:$expectedEnd\r\n", $ics);
    }

    public function testTextEscaping(): void
    {
        $event = new CalendarEvent(
            title: 'Symfony, UX; test',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
            description: "Line 1\nLine 2",
            location: 'A\\B',
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("SUMMARY:Symfony\\, UX\\; test\r\n", $ics);
        $this->assertStringContainsString('DESCRIPTION:Line 1\nLine 2', $ics);
        $this->assertStringContainsString('LOCATION:A\\\\B', $ics);
    }

    public function testLineFoldingAtSeventyFiveOctets(): void
    {
        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
            description: str_repeat('a', 300),
        );

        $ics = $this->builder->build($event);

        foreach (explode("\r\n", $ics) as $line) {
            $this->assertLessThanOrEqual(75, \strlen($line), \sprintf('Line "%s" exceeds 75 octets.', $line));
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedUtf8Provider(): iterable
    {
        yield 'continuation bytes' => [str_repeat("\x80", 200)];
        yield 'continuation bytes after text' => [str_repeat('a', 60).str_repeat("\xBF", 80).'b'];
        yield 'lead bytes' => [str_repeat("\xF0", 200)];
        yield 'ISO-8859-1' => [str_repeat("\xE9", 200)];
    }

    #[DataProvider('malformedUtf8Provider')]
    public function testLineFoldingReplacesMalformedUtf8(string $text): void
    {
        $event = new CalendarEvent(
            title: $text,
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
            description: $text,
            location: $text,
            url: 'https://example.com/'.$text,
            reminders: [CalendarReminder::before(minutes: 15, description: $text)],
        );

        $ics = $this->builder->build($event);

        $this->assertTrue(mb_check_encoding($ics, 'UTF-8'));
        foreach (explode("\r\n", $ics) as $line) {
            $this->assertLessThanOrEqual(75, \strlen($line), \sprintf('Line "%s" exceeds 75 octets.', $line));
        }
        $this->assertStringContainsString("\r\nSUMMARY:".mb_scrub($text, 'UTF-8')."\r\n", str_replace("\r\n ", '', $ics));
    }

    /**
     * @return iterable<string, array{CalendarReminder, string}>
     */
    public static function triggerFormatProvider(): iterable
    {
        yield 'minutes' => [CalendarReminder::before(minutes: 15), '-PT15M'];
        yield 'exact hours' => [CalendarReminder::before(hours: 2), '-PT2H'];
        yield 'exact days' => [CalendarReminder::before(days: 1), '-P1D'];
        yield 'exact weeks' => [CalendarReminder::before(weeks: 1), '-P1W'];
        yield 'mixed not divisible by 60' => [CalendarReminder::before(hours: 23, minutes: 88), '-PT1468M'];
        yield 'mixed hours and minutes' => [CalendarReminder::before(hours: 1, minutes: 30), '-PT90M'];
    }

    #[DataProvider('triggerFormatProvider')]
    public function testTriggerFormat(CalendarReminder $reminder, string $expectedTrigger): void
    {
        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
            reminders: [$reminder],
        );

        $this->assertStringContainsString("TRIGGER:$expectedTrigger\r\n", $this->builder->build($event));
    }

    public function testValarmBlockFromReminders(): void
    {
        $event = new CalendarEvent(
            title: 'Demo',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
            reminders: [CalendarReminder::before(minutes: 15, description: 'Stand-up')],
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("BEGIN:VALARM\r\n", $ics);
        $this->assertStringContainsString("TRIGGER:-PT15M\r\n", $ics);
        $this->assertStringContainsString("END:VALARM\r\n", $ics);
    }

    public function testRrulePassthrough(): void
    {
        $event = new CalendarEvent(
            title: 'Weekly',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('UTC')),
            end: new \DateTimeImmutable('2026-05-14 10:00', new \DateTimeZone('UTC')),
            recurrence: CalendarRecurrence::weekly(count: 10),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("RRULE:FREQ=WEEKLY;COUNT=10\r\n", $ics);
    }

    public function testUntilOfAllDayEventIsDate(): void
    {
        $event = new CalendarEvent(
            title: 'Trip',
            start: new \DateTimeImmutable('2026-05-14', new \DateTimeZone('Europe/Paris')),
            end: new \DateTimeImmutable('2026-05-14', new \DateTimeZone('Europe/Paris')),
            allDay: true,
            recurrence: CalendarRecurrence::daily(interval: 2, until: new \DateTimeImmutable('2026-05-20', new \DateTimeZone('Europe/Paris'))),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("RRULE:FREQ=DAILY;INTERVAL=2;UNTIL=20260520\r\n", $ics);
    }

    public function testUntilOfTimedEventIsUtc(): void
    {
        $event = new CalendarEvent(
            title: 'Standup',
            start: new \DateTimeImmutable('2026-05-14 09:00', new \DateTimeZone('Europe/Paris')),
            end: new \DateTimeImmutable('2026-05-14 09:30', new \DateTimeZone('Europe/Paris')),
            recurrence: CalendarRecurrence::daily(until: new \DateTimeImmutable('2026-05-20 18:00', new \DateTimeZone('Europe/Paris'))),
        );

        $ics = $this->builder->build($event);

        $this->assertStringContainsString("RRULE:FREQ=DAILY;UNTIL=20260520T160000Z\r\n", $ics);
    }
}
