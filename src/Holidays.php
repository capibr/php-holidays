<?php

declare(strict_types=1);

namespace Capibr\Holidays;

use DateTimeInterface;
use InvalidArgumentException;
use OutOfRangeException;

/**
 * Feriados nacionais e estaduais do Brasil e os pontos facultativos federais, para os anos
 * de 1950 a 9999. As datas são datas de calendário (Y-m-d): sem hora do dia e sem fuso horário.
 *
 * Funções estáticas que espelham as do TypeScript:
 *
 * | PHP                                              | TypeScript                                   |
 * | ------------------------------------------------ | -------------------------------------------- |
 * | `Holidays::holidays($year, $uf)`                 | `holidays(year, { uf })`                     |
 * | `Holidays::isHoliday($date, $uf, $optional)`     | `isHoliday(date, { uf, optional })`          |
 * | `Holidays::nextHoliday($date, $uf, $optional)`   | `nextHoliday(date, { uf, optional })`        |
 * | `Holidays::easter($year)`                        | `easter(year)`                               |
 *
 * @api
 */
final class Holidays
{
    /** Os 26 estados e o Distrito Federal, em ordem alfabética. */
    public const UFS = [
        'AC', 'AL', 'AM', 'AP', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MG', 'MS', 'MT', 'PA',
        'PB', 'PE', 'PI', 'PR', 'RJ', 'RN', 'RO', 'RR', 'RS', 'SC', 'SE', 'SP', 'TO',
    ];

    /**
     * Todos os feriados e pontos facultativos de $year, em ordem de data: os nacionais, mais os
     * estaduais de $uf quando informado. Uma entrada por data: quando duas regras caem no mesmo
     * dia, o feriado nacional vence o estadual, que vence o ponto facultativo; entre dois do
     * mesmo tipo, vence o que vem primeiro nas regras.
     *
     * @return list<Holiday>
     */
    public static function holidays(int $year, ?string $uf = null): array
    {
        Dates::assertYear($year);
        $uf = self::normalizeUf($uf);
        [$easterMonth, $easterDay] = Dates::easter($year);
        $easter = Dates::toDayNumber($year, $easterMonth, $easterDay);
        $found = [];
        foreach (Rules::ALL as $rule) {
            if ($year < $rule['since'] || ($rule['uf'] !== null && $rule['uf'] !== $uf)) {
                continue;
            }
            $day = $rule['easter'] === null
                ? Dates::toDayNumber($year, $rule['month'], $rule['day'])
                : $easter + $rule['easter'];
            $type = HolidayType::from($rule['type']);
            $date = Dates::format(...Dates::fromDayNumber($day));
            $found[] = [
                'holiday' => new Holiday($date, $rule['name'], $type, $rule['uf'], $rule['law']),
                'day' => $day,
                'rank' => $type->rank(),
            ];
        }
        // usort() é estável desde o PHP 8.0, então entradas iguais mantêm a ordem das regras.
        usort($found, static fn (array $a, array $b): int => [$a['day'], $a['rank']] <=> [$b['day'], $b['rank']]);
        $result = [];
        $last = null;
        foreach ($found as ['holiday' => $holiday]) {
            if ($holiday->date !== $last) {
                $result[] = $holiday;
                $last = $holiday->date;
            }
        }

        return $result;
    }

    /**
     * True quando $date (uma string Y-m-d ou um DateTimeInterface, lido como data de
     * calendário) é feriado nacional, ou estadual de $uf. Pontos facultativos só contam com
     * $optional.
     */
    public static function isHoliday(string|DateTimeInterface $date, ?string $uf = null, bool $optional = false): bool
    {
        [$year, $month, $day] = Dates::parse($date);
        $iso = Dates::format($year, $month, $day);
        foreach (self::holidays($year, $uf) as $holiday) {
            if ($holiday->date === $iso && self::counts($holiday, $optional)) {
                return true;
            }
        }

        return false;
    }

    /**
     * O primeiro feriado depois de $date (a própria data não entra), com as mesmas regras de
     * isHoliday(). Lança OutOfRangeException quando não há nenhum até o ano 9999.
     */
    public static function nextHoliday(string|DateTimeInterface $date, ?string $uf = null, bool $optional = false): Holiday
    {
        [$year, $month, $day] = Dates::parse($date);
        $iso = Dates::format($year, $month, $day);
        for (; $year <= Dates::MAX_YEAR; $year++) {
            foreach (self::holidays($year, $uf) as $holiday) {
                if ($holiday->date > $iso && self::counts($holiday, $optional)) {
                    return $holiday;
                }
            }
        }

        throw new OutOfRangeException(sprintf('No holiday after %s up to the year %d.', $iso, Dates::MAX_YEAR));
    }

    /** Domingo de Páscoa de $year como Y-m-d (anos de 1950 a 9999). */
    public static function easter(int $year): string
    {
        Dates::assertYear($year);

        return Dates::format($year, ...Dates::easter($year));
    }

    private static function counts(Holiday $holiday, bool $optional): bool
    {
        return $holiday->type !== HolidayType::Optional || $optional;
    }

    /**
     * Lê a sigla de um estado: os espaços em branco das pontas (o que trim() remove) e a caixa
     * das letras ASCII são ignorados. null quer dizer nenhum estado.
     */
    private static function normalizeUf(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $code = strtoupper(trim($value));
        // UFS só tem letras, então uma comparação frouxa é uma comparação simples de strings.
        if (!in_array($code, self::UFS)) {
            throw new InvalidArgumentException(sprintf('Unknown UF "%s".', $value));
        }

        return $code;
    }
}
