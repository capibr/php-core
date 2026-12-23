<?php

declare(strict_types=1);

namespace Capibr\Core\Support;

/**
 * Random helpers shared by document generators.
 *
 * Intended for producing test fixtures, not a cryptographic source of identifiers.
 *
 * @api
 */
final class Random
{
    /** @var (\Closure(int, int): int)|null */
    private static ?\Closure $source = null;

    /** Returns a random integer in the inclusive range [$min, $max]. */
    public static function randomInt(int $min, int $max): int
    {
        return self::$source === null ? random_int($min, $max) : (self::$source)($min, $max);
    }

    /** Returns a string of $length random digits, keeping an optional fixed prefix. */
    public static function randomDigits(int $length, string $prefix = ''): string
    {
        $out = $prefix;
        for ($i = strlen($prefix); $i < $length; $i++) {
            $out .= self::randomInt(0, 9);
        }

        return $out;
    }

    /**
     * Replaces the number source behind {@see randomInt()}; null restores random_int().
     *
     * A test seam: PHP cannot stub random_int(), so tests of generators pass a
     * closure here to draw fixed numbers (the TypeScript tests stub Math.random()).
     *
     * @internal
     *
     * @param (\Closure(int, int): int)|null $source
     */
    public static function useSource(?\Closure $source): void
    {
        self::$source = $source;
    }
}
