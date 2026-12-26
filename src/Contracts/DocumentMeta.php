<?php

declare(strict_types=1);

namespace Capibr\Core\Contracts;

/**
 * Metadados extraídos de um documento válido, offline, do próprio número.
 *
 * Todo campo aceita null e só é preenchido pelos validadores em que faz
 * sentido (por exemplo, {@see self::$uf} no CPF, {@see self::$type} no CNS).
 * Um validador sem nada a extrair devolve `null` em vez de uma instância com
 * todos os campos nulos (veja {@see ValidationResult::$meta}).
 *
 * O conjunto de campos espelha o formato `DocumentMeta` do TypeScript, para paridade.
 *
 * @api
 */
final readonly class DocumentMeta
{
    public function __construct(
        /** Unidade federativa, por exemplo 'SP' (região fiscal do CPF, IE). */
        public ?string $uf = null,
        /** Subtipo do documento, por exemplo 'definitive' ou 'provisional' no CNS. */
        public ?string $type = null,
        /** Bandeira do cartão deduzida do BIN (melhor esforço), por exemplo 'visa'. */
        public ?string $brand = null,
        /** Tipo da chave PIX, por exemplo 'cpf', 'cnpj', 'email', 'phone', 'evp'. */
        public ?string $keyType = null,
        /** CNPJ: se é a matriz, e não uma filial. */
        public ?bool $isHeadOffice = null,
        /** CNPJ: se o número usa o formato alfanumérico. */
        public ?bool $isAlphanumeric = null,
        /** Layout da placa, por exemplo 'mercosul' ou 'old'. */
        public ?string $pattern = null,
    ) {
    }
}
