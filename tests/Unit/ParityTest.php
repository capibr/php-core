<?php

declare(strict_types=1);

use Capibr\Core\Contracts\ReasonCode;

/**
 * Walks up from $start to the nearest spec/$file, so the test works from any copy of the
 * package (Infection runs it from a temporary directory).
 */
function coreSpecPath(string $start, string $file): string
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

describe('Parity: ReasonCode matches spec/schema/reasons.json', function () {
    it('has the same codes, in the same precedence order', function () {
        $json = (string) file_get_contents(coreSpecPath(__DIR__, 'schema/reasons.json'));

        /** @var list<array{code: string, order: int}> $reasons */
        $reasons = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        usort($reasons, fn (array $a, array $b): int => $a['order'] <=> $b['order']);

        expect(array_map(fn (ReasonCode $c): string => $c->value, ReasonCode::cases()))
            ->toBe(array_column($reasons, 'code'));
    });
});
