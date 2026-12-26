<?php

declare(strict_types=1);

namespace Capibr\Core\Support;

/**
 * As unidades federativas e a regra única com que todos os pacotes leem a sigla de um estado.
 *
 * Espelha `normalizeUf()` e `UFS` do TypeScript.
 *
 * @api
 */
final class Uf
{
    /** As 26 siglas de estado e a do Distrito Federal, em ordem alfabética. */
    public const ALL = [
        'AC', 'AL', 'AM', 'AP', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MG', 'MS', 'MT', 'PA',
        'PB', 'PE', 'PI', 'PR', 'RJ', 'RN', 'RO', 'RR', 'RS', 'SC', 'SE', 'SP', 'TO',
    ];

    /**
     * Lê a sigla de um estado: trim() tira das pontas só espaço, tabulação, quebra de linha,
     * retorno de carro, NUL e tabulação vertical; strtoupper() põe em maiúscula só as letras
     * ASCII; o resultado precisa ser uma das 27 siglas de {@see self::ALL}. Nenhum outro
     * caractere é removido, então 'S P' não é estado.
     *
     * @return string|null A sigla em maiúsculas, ou null quando o valor não indica um estado.
     */
    public static function normalize(string $value): ?string
    {
        $code = strtoupper(trim($value));

        // ALL só tem letras, então a comparação frouxa é uma comparação simples de strings.
        return in_array($code, self::ALL) ? $code : null;
    }
}
