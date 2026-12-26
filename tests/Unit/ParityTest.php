<?php

declare(strict_types=1);

use Capibr\Holidays\Holiday;
use Capibr\Holidays\Holidays;

/*
 * Paridade entre linguagens: spec/holidays.json, na raiz do repositório, é lido por este
 * arquivo, por packages/js/holidays/tests/parity.test.ts e pelos testes de paridade de Python
 * e Java. Inclua ou altere casos só nesse JSON.
 */

/**
 * Sobe a partir de $start até o spec/$file mais próximo, para o teste funcionar em
 * qualquer cópia do pacote (o Infection o roda a partir de um diretório temporário).
 */
function holidaysSpecPath(string $start, string $file): string
{
    $dir = $start;
    while (!is_file($dir . '/spec/' . $file)) {
        $parent = dirname($dir);
        if ($parent === $dir) {
            throw new RuntimeException("spec/{$file} not found above {$start}");
        }
        $dir = $parent;
    }

    return $dir . '/spec/' . $file;
}

/** @return array{date: string, name: string, type: string, uf: string|null} */
function holidaysStrip(Holiday $holiday): array
{
    return ['date' => $holiday->date, 'name' => $holiday->name, 'type' => $holiday->type->value, 'uf' => $holiday->uf];
}

/** @param array{year?: int, date?: string, uf?: string, optional?: bool} $args */
function holidaysRun(string $function, array $args): mixed
{
    $uf = $args['uf'] ?? null;
    $optional = $args['optional'] ?? false;

    return match ($function) {
        'holidays' => array_map(holidaysStrip(...), Holidays::holidays($args['year'] ?? 0, $uf)),
        'isHoliday' => Holidays::isHoliday($args['date'] ?? '', $uf, $optional),
        'nextHoliday' => holidaysStrip(Holidays::nextHoliday($args['date'] ?? '', $uf, $optional)),
        'easter' => Holidays::easter($args['year'] ?? 0),
        default => throw new LogicException("Unknown function {$function}"),
    };
}

/**
 * @var array{
 *     document: string,
 *     cases: list<array{function: string, args: array{year?: int, date?: string, uf?: string, optional?: bool}, expected?: mixed, error?: bool}>,
 * } $spec
 */
$spec = json_decode((string) file_get_contents(holidaysSpecPath(__DIR__, 'holidays.json')), true, 512, JSON_THROW_ON_ERROR);

describe('Parity: spec/holidays.json, same answers in PHP and TypeScript', function () use ($spec) {
    it('is the holidays spec', function () use ($spec) {
        expect($spec['document'])->toBe('holidays')
            ->and(count($spec['cases']))->toBeGreaterThanOrEqual(30);
    });

    foreach ($spec['cases'] as $i => $case) {
        $name = sprintf('case %d %s %s', $i, $case['function'], json_encode($case['args'], JSON_THROW_ON_ERROR));

        it($name, function () use ($case) {
            if (($case['error'] ?? false) === true) {
                expect(fn () => holidaysRun($case['function'], $case['args']))->toThrow(Exception::class);
            } else {
                expect(holidaysRun($case['function'], $case['args']))->toBe($case['expected']);
            }
        });
    }
});
