<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\CalendarLink\Ics;

use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\Clock\NativeClock;
use Symfony\Component\Uid\Factory\UuidFactory;
use Symfony\UX\CalendarLink\CalendarEvent;
use Symfony\UX\CalendarLink\CalendarReminder;

/**
 * @author Imad ZAIRIG <imadzairig@gmail.com>
 *
 * @internal
 */
final class IcsBuilder
{
    private const CRLF = "\r\n";
    private const PRODID = '-//Symfony//UX Calendar Link//EN';
    private const TWO_YEARS = 63072000;
    // 0003-01-01T00:00:00Z and 9997-12-31T23:59:59Z, so that two years around them still have four digits
    private const MIN_REFERENCE = -62072524800;
    private const MAX_REFERENCE = 253339228799;
    // Uuid::v5(NAMESPACE_DNS, 'ux.symfony.com'), frozen: changing it changes every derived UID.
    private const UID_NAMESPACE = 'c7762b19-6d40-547b-9037-e90ffec34fb2';

    private readonly UuidFactory $uuidFactory;

    public function __construct(
        ?UuidFactory $uuidFactory = null,
        private readonly ClockInterface $clock = new NativeClock(),
    ) {
        $this->uuidFactory = $uuidFactory ?? new UuidFactory();
    }

    public function build(CalendarEvent $event): string
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:'.self::PRODID,
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            ...$this->formatVtimezones($event),
            'BEGIN:VEVENT',
            'UID:'.$this->uid($event),
            'DTSTAMP:'.$this->formatUtc($this->clock->now()),
            ...$this->formatDateLines($event),
            'SUMMARY:'.$this->escape($event->title),
        ];

        if (null !== $event->description && '' !== $event->description) {
            $lines[] = 'DESCRIPTION:'.$this->escape($event->description);
        }

        if (null !== $event->location && '' !== $event->location) {
            $lines[] = 'LOCATION:'.$this->escape($event->location);
        }

        if (null !== $event->url && '' !== $event->url) {
            $lines[] = 'URL:'.$event->url;
        }

        if (null !== $event->recurrence) {
            $lines[] = 'RRULE:'.$event->recurrence->getRrule($event->allDay);
        }

        foreach ($event->reminders as $reminder) {
            array_push($lines, ...$this->formatAlarm($reminder));
        }

        $lines[] = 'END:VEVENT';
        $lines[] = 'END:VCALENDAR';

        $folded = array_map([$this, 'fold'], $lines);

        return implode(self::CRLF, $folded).self::CRLF;
    }

    private function uid(CalendarEvent $event): string
    {
        if (null !== $event->uid) {
            return $event->uid->toRfc4122();
        }

        // Derive a stable UUIDv5 from the event identity, so the same event always
        // serializes to the same UID instead of a random one clients treat as a new event.
        $identity = implode('|', [
            $event->title,
            $event->start->format(\DateTimeInterface::ATOM),
            $event->end->format(\DateTimeInterface::ATOM),
            $event->location ?? '',
        ]);

        return $this->uuidFactory->nameBased(self::UID_NAMESPACE)->create($identity)->toRfc4122();
    }

    /**
     * @return list<string>
     */
    private function formatDateLines(CalendarEvent $event): array
    {
        if ($event->allDay) {
            // DTEND is exclusive for all-day events: the user-visible last day
            // must be incremented by one.
            $start = $event->start->setTime(0, 0, 0);
            $end = $event->end->setTime(0, 0, 0)->modify('+1 day');

            return [
                'DTSTART;VALUE=DATE:'.$start->format('Ymd'),
                'DTEND;VALUE=DATE:'.$end->format('Ymd'),
            ];
        }

        return [
            $this->formatTimedLine('DTSTART', $event->start),
            $this->formatTimedLine('DTEND', $event->end),
        ];
    }

    /**
     * A region time zone is serialized as local time anchored with `;TZID=`, so a recurring
     * local time (e.g. 09:00) stays fixed across DST instead of drifting by an hour. UTC,
     * abbreviations and fixed offsets have no DST transitions, so the lossless `...Z` form is kept.
     */
    private function formatTimedLine(string $property, \DateTimeImmutable $dt): string
    {
        $tz = $dt->getTimezone();

        if ($this->isRegionZone($tz)) {
            return $property.';TZID='.$tz->getName().':'.$dt->format('Ymd\THis');
        }

        return $property.':'.$this->formatUtc($dt);
    }

    /**
     * @return list<string>
     */
    private function formatVtimezones(CalendarEvent $event): array
    {
        $lines = [];
        foreach ($this->timezones($event) as $timezone) {
            array_push($lines, ...$this->formatVtimezone($timezone, $event->start));
        }

        return $lines;
    }

    /**
     * @return list<\DateTimeZone>
     */
    private function timezones(CalendarEvent $event): array
    {
        if ($event->allDay) {
            return [];
        }

        $timezones = [];
        foreach ([$event->start->getTimezone(), $event->end->getTimezone()] as $tz) {
            if ($this->isRegionZone($tz)) {
                $timezones[$tz->getName()] = $tz;
            }
        }

        return array_values($timezones);
    }

    private function isRegionZone(\DateTimeZone $tz): bool
    {
        // UTC, abbreviations and fixed offsets (e.g. "EST", "+02:00") have no DST transitions, so no VTIMEZONE is needed.
        return 'UTC' !== $tz->getName() && false !== $tz->getLocation();
    }

    /**
     * @return list<string>
     */
    private function formatVtimezone(\DateTimeZone $tz, \DateTimeImmutable $reference): array
    {
        $lines = ['BEGIN:VTIMEZONE', 'TZID:'.$tz->getName()];

        foreach ($this->timezoneRules($tz, $reference) as $rule) {
            array_push($lines, ...$rule);
        }

        $lines[] = 'END:VTIMEZONE';

        return $lines;
    }

    /**
     * The STANDARD and DAYLIGHT rules in effect at $reference. They start before it, as a rule doesn't apply to
     * the dates before its onset, and are repeated every year so the VTIMEZONE stays valid for open-ended recurrences.
     *
     * @return list<list<string>>
     */
    private function timezoneRules(\DateTimeZone $tz, \DateTimeImmutable $reference): array
    {
        // getTransitions() computes every year between the end of the time zone database and the requested range
        $refTs = max(self::MIN_REFERENCE, min(self::MAX_REFERENCE, $reference->getTimestamp()));
        $transitions = $tz->getTransitions($refTs - self::TWO_YEARS, $refTs + self::TWO_YEARS);

        /** @var array<string, int> $onsets */
        $onsets = [];
        /** @var array<string, bool> $recurring */
        $recurring = [];
        for ($i = 1, $count = \count($transitions); $i < $count; ++$i) {
            $type = $transitions[$i]['isdst'] ? 'DAYLIGHT' : 'STANDARD';

            if (!isset($onsets[$type]) || $transitions[$i]['ts'] <= $refTs) {
                $onsets[$type] = $i;
                $recurring[$type] = false;
            } else {
                $recurring[$type] = $transitions[$i]['offset'] === $transitions[$onsets[$type]]['offset'];
            }
        }

        $rules = [];
        if ([] === $onsets || $transitions[min($onsets)]['ts'] > $refTs) {
            // No transition before $reference: the offset is the one in effect since the start of the period.
            $rules[] = $this->timezoneRule($transitions[0]['isdst'] ? 'DAYLIGHT' : 'STANDARD', $transitions[0], $transitions[0], false);
        }

        foreach ($onsets as $type => $i) {
            $rules[] = $this->timezoneRule($type, $transitions[$i], $transitions[$i - 1], $recurring[$type]);
        }

        return $rules;
    }

    /**
     * @param array{ts: int, time: string, offset: int, isdst: bool, abbr: string} $transition
     * @param array{ts: int, time: string, offset: int, isdst: bool, abbr: string} $previous
     *
     * @return list<string>
     */
    private function timezoneRule(string $type, array $transition, array $previous, bool $recurring): array
    {
        $onset = $transition['ts'] + $previous['offset'];

        $lines = [
            'BEGIN:'.$type,
            'DTSTART:'.gmdate('Ymd\THis', $onset),
            'TZOFFSETFROM:'.$this->formatOffset($previous['offset']),
            'TZOFFSETTO:'.$this->formatOffset($transition['offset']),
            'TZNAME:'.$transition['abbr'],
        ];

        if ($recurring) {
            $lines[] = 'RRULE:'.$this->yearlyRule($onset);
        }

        $lines[] = 'END:'.$type;

        return $lines;
    }

    private function yearlyRule(int $onset): string
    {
        $days = ['SU', 'MO', 'TU', 'WE', 'TH', 'FR', 'SA'];
        $dayOfMonth = (int) gmdate('j', $onset);
        $ordinal = $dayOfMonth + 7 > (int) gmdate('t', $onset) ? -1 : (int) ceil($dayOfMonth / 7);

        return \sprintf('FREQ=YEARLY;BYMONTH=%d;BYDAY=%d%s', (int) gmdate('n', $onset), $ordinal, $days[(int) gmdate('w', $onset)]);
    }

    private function formatOffset(int $seconds): string
    {
        $sign = $seconds < 0 ? '-' : '+';
        $seconds = abs($seconds);

        return \sprintf('%s%02d%02d', $sign, intdiv($seconds, 3600), intdiv($seconds % 3600, 60));
    }

    /**
     * @return list<string>
     */
    private function formatAlarm(CalendarReminder $reminder): array
    {
        return [
            'BEGIN:VALARM',
            'ACTION:DISPLAY',
            'TRIGGER:'.$this->formatTrigger($reminder->minutesBefore),
            'DESCRIPTION:'.$this->escape('' !== $reminder->description ? $reminder->description : 'Reminder'),
            'END:VALARM',
        ];
    }

    private function formatTrigger(int $minutesBefore): string
    {
        if (0 === $minutesBefore % 10080) {
            return '-P'.($minutesBefore / 10080).'W';
        }
        if (0 === $minutesBefore % 1440) {
            return '-P'.($minutesBefore / 1440).'D';
        }
        if (0 === $minutesBefore % 60) {
            return '-PT'.($minutesBefore / 60).'H';
        }

        return '-PT'.$minutesBefore.'M';
    }

    private function formatUtc(\DateTimeInterface $dt): string
    {
        return \DateTimeImmutable::createFromInterface($dt)
            ->setTimezone(new \DateTimeZone('UTC'))
            ->format('Ymd\THis\Z');
    }

    private function escape(string $text): string
    {
        $text = str_replace(['\\', ',', ';'], ['\\\\', '\\,', '\\;'], $text);

        return str_replace(["\r\n", "\r", "\n"], '\\n', $text);
    }

    private function fold(string $line): string
    {
        if (\strlen($line) <= 75) {
            return $line;
        }

        // mb_strcut() can return empty chunks on malformed UTF-8, which would make the loop below endless
        $line = mb_scrub($line, 'UTF-8');

        $result = mb_strcut($line, 0, 75, 'UTF-8');
        $offset = \strlen($result);

        while ($offset < \strlen($line)) {
            $chunk = mb_strcut($line, $offset, 74, 'UTF-8');
            $result .= self::CRLF.' '.$chunk;
            $offset += \strlen($chunk);
        }

        return $result;
    }
}
