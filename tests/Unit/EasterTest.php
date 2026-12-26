<?php

declare(strict_types=1);

use Capibr\Holidays\Holidays;

it('gives Easter Sunday', function () {
    expect(Holidays::easter(2026))->toBe('2026-04-05')
        ->and(Holidays::easter(2025))->toBe('2025-04-20')
        ->and(Holidays::easter(2285))->toBe('2285-03-22')
        ->and(Holidays::easter(2038))->toBe('2038-04-25');
});

it('matches python-dateutil (dateutil.easter.easter) for every year from 1950 to 9999', function () {
    $dates = [];
    for ($year = 1950; $year <= 9999; $year++) {
        $dates[] = Holidays::easter($year);
    }
    // sha256 da mesma lista separada por vírgulas montada com python-dateutil 2.9.0.
    expect(hash('sha256', implode(',', $dates)))
        ->toBe('2a6394b4bf21b6add8d9aa6d891eb69895a6252e9fc7694a6ef44153c664a46b');
});

it('agrees with easter_days() of ext/calendar when it is loaded', function () {
    expect(true)->toBeTrue();
    if (!function_exists('easter_days')) {
        return;
    }
    for ($year = 1950; $year <= 2200; $year++) {
        $march21 = new DateTimeImmutable(sprintf('%04d-03-21', $year));
        expect(Holidays::easter($year))->toBe($march21->modify('+' . easter_days($year) . ' days')->format('Y-m-d'));
    }
});

it('checks the year', function () {
    expect(fn () => Holidays::easter(1949))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Holidays::easter(10000))->toThrow(InvalidArgumentException::class);
});
