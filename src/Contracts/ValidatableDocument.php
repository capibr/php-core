<?php

declare(strict_types=1);

namespace Capibr\Core\Contracts;

use Capibr\Core\Exceptions\ValidationException;

/**
 * Contrato dos validadores de documentos.
 *
 * Define a API pública que todo validador de documento implementa: validação
 * completa, atalho booleano, validação que lança exceção, listas de permissão e
 * de bloqueio que ignoram o formato e acesso à entrada bruta.
 *
 * @api
 *
 * @see AbstractValidatableDocument Base com a implementação padrão.
 */
interface ValidatableDocument
{
    /**
     * Valida o valor atual e devolve um resultado completo.
     *
     * @return ValidationResult Resultado com validade, motivo, forma normalizada e metadados.
     */
    public function validate(): ValidationResult;

    /**
     * Atalho booleano de {@see validate()}: true quando válido.
     */
    public function isValid(): bool;

    /**
     * Valida ou lança exceção.
     *
     * @throws ValidationException Quando o valor é inválido; carrega o motivo estruturado.
     */
    public function validateOrFail(): void;

    /**
     * Rejeita à força os valores informados, seja qual for o dígito verificador (ignora o formato).
     *
     * @param list<string> $values
     * @return static
     */
    public function denyList(array $values): static;

    /**
     * Aceita à força os valores informados, seja qual for o dígito verificador (ignora o formato).
     *
     * @param list<string> $values
     * @return static
     */
    public function allowList(array $values): static;

    /**
     * Devolve a entrada bruta (como foi recebida).
     */
    public function raw(): string;

    /**
     * Devolve o valor canônico, sem formatação (sem nenhum caractere de máscara).
     */
    public function strip(): string;

    /**
     * Devolve o valor com a máscara canônica aplicada (melhor esforço).
     *
     * Auxiliar de apresentação, não valida. Se o valor limpo não cabe na máscara
     * do documento, ele é devolvido sem alteração.
     */
    public function format(): string;
}
