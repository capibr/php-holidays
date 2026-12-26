<?php

declare(strict_types=1);

namespace Capibr\Holidays;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;

/**
 * Datas de calendário como inteiros (dias desde 1970-01-01, em UTC), para que nenhum fuso
 * horário possa mover uma data.
 *
 * @internal
 */
final class Dates
{
    /** Primeiro ano com calendário completo sob a Lei nº 662/1949, a base dos feriados nacionais. */
    public const MIN_YEAR = 1950;

    /** Último ano que uma data Y-m-d comporta. */
    public const MAX_YEAR = 9999;

    public static function isLeapYear(int $year): bool
    {
        return $year % 4 === 0 && ($year % 100 !== 0 || $year % 400 === 0);
    }

    public static function daysInMonth(int $year, int $month): int
    {
        if ($month === 2) {
            return self::isLeapYear($year) ? 29 : 28;
        }

        return $month === 4 || $month === 6 || $month === 9 || $month === 11 ? 30 : 31;
    }

    public static function assertYear(int $year): void
    {
        if ($year < self::MIN_YEAR || $year > self::MAX_YEAR) {
            throw new InvalidArgumentException(sprintf(
                'The year must be between %d and %d, got %d.',
                self::MIN_YEAR,
                self::MAX_YEAR,
                $year,
            ));
        }
    }

    /**
     * Lê uma data de calendário de uma string Y-m-d ou de um DateTimeInterface, que é lido com
     * o próprio ano, mês e dia (format('Y-m-d') no próprio fuso horário).
     *
     * @return array{int, int, int} ano, mês e dia
     */
    public static function parse(string|DateTimeInterface $value): array
    {
        $text = $value instanceof DateTimeInterface ? $value->format('Y-m-d') : $value;
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $text) !== 1) {
            throw new InvalidArgumentException(sprintf('Expected a date as Y-m-d, got "%s".', $text));
        }
        [$year, $month, $day] = array_map(intval(...), explode('-', $text));
        if ($month < 1 || $month > 12 || $day < 1 || $day > self::daysInMonth($year, $month)) {
            throw new InvalidArgumentException(sprintf('%s is not a calendar date.', $text));
        }
        self::assertYear($year);

        return [$year, $month, $day];
    }

    public static function format(int $year, int $month, int $day): string
    {
        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    /** Dias desde 1970-01-01 de uma data do calendário gregoriano proléptico, em UTC. */
    public static function toDayNumber(int $year, int $month, int $day): int
    {
        return intdiv((new DateTimeImmutable(sprintf('%04d-%02d-%02d UTC', $year, $month, $day)))->getTimestamp(), 86400);
    }

    /**
     * O inverso de toDayNumber().
     *
     * @return array{int, int, int} ano, mês e dia
     */
    public static function fromDayNumber(int $dayNumber): array
    {
        $date = new DateTimeImmutable('@' . $dayNumber * 86400);

        return [(int) $date->format('Y'), (int) $date->format('n'), (int) $date->format('j')];
    }

    /**
     * Domingo de Páscoa do calendário gregoriano: o "algoritmo gregoriano anônimo" de Jean Meeus,
     * Astronomical Algorithms, 2ª ed., capítulo 8, com os dois passos f = (b + 8) / 25 e
     * g = (b - f + 1) / 3 reunidos no equivalente g = (8b + 13) / 25.
     *
     * @return array{int, int} mês e dia
     */
    public static function easter(int $year): array
    {
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $g = intdiv(8 * $b + 13, 25);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $n = $h + $l - 7 * $m + 114;

        return [intdiv($n, 31), $n % 31 + 1];
    }
}
