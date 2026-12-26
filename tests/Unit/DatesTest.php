<?php

declare(strict_types=1);

use Capibr\Holidays\Dates;

it('knows the leap years of the Gregorian calendar', function () {
    expect(array_map(Dates::isLeapYear(...), [1996, 2000, 2024, 2400]))->toBe([true, true, true, true])
        ->and(array_map(Dates::isLeapYear(...), [1900, 2023, 2100, 2025]))->toBe([false, false, false, false]);
});

it('knows the length of every month', function () {
    expect(array_map(fn (int $m) => Dates::daysInMonth(2023, $m), range(1, 12)))
        ->toBe([31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31])
        ->and(Dates::daysInMonth(2024, 2))->toBe(29)
        ->and(fn () => Dates::parse('2024-02-30'))->toThrow(InvalidArgumentException::class);
});

it('checks the year range', function () {
    expect(Dates::MIN_YEAR)->toBe(1950)
        ->and(Dates::MAX_YEAR)->toBe(9999);
    Dates::assertYear(1950);
    Dates::assertYear(9999);
    expect(fn () => Dates::assertYear(1949))
        ->toThrow(InvalidArgumentException::class, 'The year must be between 1950 and 9999, got 1949.')
        ->and(fn () => Dates::assertYear(10000))->toThrow(InvalidArgumentException::class);
});

it('parses Y-m-d strings', function () {
    expect(Dates::parse('2026-04-21'))->toBe([2026, 4, 21])
        ->and(Dates::parse('2024-02-29'))->toBe([2024, 2, 29])
        ->and(Dates::parse('2026-12-31'))->toBe([2026, 12, 31])
        ->and(Dates::parse('2026-01-01'))->toBe([2026, 1, 1])
        ->and(fn () => Dates::parse('2026-4-21'))
        ->toThrow(InvalidArgumentException::class, 'Expected a date as Y-m-d, got "2026-4-21".')
        ->and(fn () => Dates::parse('x2026-04-21'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Dates::parse('2026-04-21x'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Dates::parse("2026-04-21\n"))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Dates::parse('2026-02-29'))
        ->toThrow(InvalidArgumentException::class, '2026-02-29 is not a calendar date.')
        ->and(fn () => Dates::parse('2026-00-01'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Dates::parse('2026-13-01'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Dates::parse('2026-01-00'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Dates::parse('2026-01-32'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Dates::parse('1900-01-01'))->toThrow(InvalidArgumentException::class);
});

it('reads a DateTimeInterface with its own calendar day', function () {
    $tz = new DateTimeZone('America/Cuiaba');
    expect(Dates::parse(new DateTimeImmutable('2026-04-21 23:59', $tz)))->toBe([2026, 4, 21])
        ->and(Dates::parse(new DateTime('2026-01-01 00:00')))->toBe([2026, 1, 1])
        ->and(fn () => Dates::parse(new DateTimeImmutable('1900-01-01')))->toThrow(InvalidArgumentException::class);
});

it('formats with zero padding', function () {
    expect(Dates::format(2026, 4, 3))->toBe('2026-04-03')
        ->and(Dates::format(999, 12, 25))->toBe('0999-12-25');
});

it('counts days from 1970-01-01 and back', function () {
    expect(Dates::toDayNumber(1970, 1, 1))->toBe(0)
        ->and(Dates::toDayNumber(2000, 3, 1))->toBe(11017)
        ->and(Dates::toDayNumber(2000, 2, 29))->toBe(11016)
        ->and(Dates::toDayNumber(1950, 1, 1))->toBe(-7305)
        ->and(Dates::toDayNumber(9999, 12, 31))->toBe(2932896)
        ->and(Dates::fromDayNumber(0))->toBe([1970, 1, 1])
        ->and(Dates::fromDayNumber(11016))->toBe([2000, 2, 29])
        ->and(Dates::fromDayNumber(2932896))->toBe([9999, 12, 31]);
    // Todo dia de um ciclo de 400 anos faz a ida e volta e concorda com o calendário do PHP.
    $start = Dates::toDayNumber(2000, 1, 1);
    $utc = new DateTimeZone('UTC');
    for ($n = $start; $n < $start + 146097; $n++) {
        [$y, $m, $d] = Dates::fromDayNumber($n);
        if (Dates::toDayNumber($y, $m, $d) !== $n
            || (new DateTimeImmutable('@' . ($n * 86400)))->setTimezone($utc)->format('Y-n-j') !== "{$y}-{$m}-{$d}") {
            throw new RuntimeException("day {$n} does not round-trip");
        }
    }
});
