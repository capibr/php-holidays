<?php

declare(strict_types=1);

/*
 * Gera src/Rules.php a partir de packages/js/holidays/scripts/rules.json, a lista única de
 * regras de feriados compartilhada com o pacote TypeScript. Rode com `composer generate`,
 * depois `composer format`, e revise o diff.
 */

$source = __DIR__ . '/../../../js/holidays/scripts/rules.json';
$target = __DIR__ . '/../src/Rules.php';

/** @var array{retrieved: string, rules: list<array<string, mixed>>} $data */
$data = json_decode((string) file_get_contents($source), true, 512, JSON_THROW_ON_ERROR);

$export = static fn (mixed $value): string => match (true) {
    $value === null => 'null',
    is_int($value) => (string) $value,
    default => "'" . str_replace(['\\', "'"], ['\\\\', "\\'"], (string) $value) . "'",
};

$urls = array_values(array_unique(array_map(static fn (array $rule): string => (string) $rule['url'], $data['rules'])));
$rows = [];
foreach ($data['rules'] as $rule) {
    $fields = [
        "'id' => " . $export($rule['id']),
        "'name' => " . $export($rule['name']),
        "'type' => " . $export($rule['type']),
        "'uf' => " . $export($rule['uf']),
        "'month' => " . $export($rule['month'] ?? 0),
        "'day' => " . $export($rule['day'] ?? 0),
        "'easter' => " . $export($rule['easter'] ?? null),
        "'since' => " . $export($rule['since'] ?? 0),
        "'law' => " . $export($rule['law']),
    ];
    $rows[] = '        [' . implode(', ', $fields) . '],';
}

$header = implode("\n", array_map(static fn (string $url): string => ' * - ' . $url, $urls));
$body = implode("\n", $rows);

$php = <<<PHP
<?php

declare(strict_types=1);

namespace Capibr\Holidays;

/**
 * ARQUIVO GERADO, não edite: rode `composer generate` (scripts/generate.php) no lugar.
 * Fonte: packages/js/holidays/scripts/rules.json, lido destas páginas oficiais em {$data['retrieved']}:
{$header}
 *
 * @internal
 */
final class Rules
{
    /**
     * Uma regra por feriado: um mês e dia fixos, ou `easter` dias depois (negativo: antes) do
     * Domingo de Páscoa, com mês e dia 0. `since` é o primeiro ano em que a regra vale, ou 0
     * quando vale para todos os anos.
     *
     * @var list<array{id: string, name: string, type: string, uf: string|null, month: int, day: int, easter: int|null, since: int, law: string}>
     */
    public const ALL = [
{$body}
    ];
}

PHP;

file_put_contents($target, $php);
echo 'wrote ' . $target . ' (' . count($data['rules']) . " rules)\n";
