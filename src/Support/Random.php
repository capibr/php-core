<?php

declare(strict_types=1);

namespace Capibr\Core\Support;

/**
 * Auxiliares de sorteio compartilhados pelos geradores de documentos.
 *
 * Feitos para produzir dados de teste, não são fonte criptográfica de identificadores.
 *
 * @api
 */
final class Random
{
    /** @var (\Closure(int, int): int)|null */
    private static ?\Closure $source = null;

    /** Devolve um inteiro aleatório no intervalo fechado [$min, $max]. */
    public static function randomInt(int $min, int $max): int
    {
        return self::$source === null ? random_int($min, $max) : (self::$source)($min, $max);
    }

    /** Devolve uma string de $length dígitos aleatórios, mantendo um prefixo fixo opcional. */
    public static function randomDigits(int $length, string $prefix = ''): string
    {
        $out = $prefix;
        for ($i = strlen($prefix); $i < $length; $i++) {
            $out .= self::randomInt(0, 9);
        }

        return $out;
    }

    /**
     * Troca a fonte de números por trás de {@see randomInt()}; null volta a random_int().
     *
     * Ponto de troca para testes: o PHP não permite substituir random_int(), então os
     * testes dos geradores passam aqui uma closure que sorteia números fixos (os testes
     * TypeScript substituem Math.random()).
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
