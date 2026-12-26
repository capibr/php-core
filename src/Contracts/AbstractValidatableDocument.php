<?php

declare(strict_types=1);

namespace Capibr\Core\Contracts;

use Capibr\Core\Exceptions\ValidationException;

/**
 * Base dos validadores de documentos.
 *
 * As subclasses implementam {@see doValidate()} com a regra do documento,
 * devolvendo `null` quando o valor é válido ou o {@see ReasonCode} que se aplica.
 * Esta classe cuida das listas de permissão e de bloqueio, da montagem dos
 * metadados e do fluxo de validate / isValid / validateOrFail.
 *
 * Estenda esta classe para criar um novo validador (cada pacote de documento
 * da Capibr faz isso).
 *
 * @api
 *
 * @see ValidatableDocument
 */
abstract class AbstractValidatableDocument implements ValidatableDocument
{
    protected string $raw;

    /** @var list<string> */
    protected array $denyList = [];

    /** @var list<string> */
    protected array $allowList = [];

    public function __construct(string $value)
    {
        $this->raw = $value;
    }

    /** Devolve a entrada bruta, como foi recebida. */
    public function raw(): string
    {
        return $this->raw;
    }

    /** Devolve o valor canônico, sem formatação (sem nenhum caractere de máscara). */
    public function strip(): string
    {
        return $this->sanitize($this->raw);
    }

    /**
     * Devolve o valor com a máscara canônica aplicada (melhor esforço).
     *
     * Auxiliar de apresentação, não valida. Delega a {@see mask()}, que devolve
     * o valor limpo sem alteração quando ele não cabe na máscara.
     */
    public function format(): string
    {
        return $this->mask($this->sanitize($this->raw));
    }

    /**
     * @param list<string> $values
     * @return static
     */
    public function denyList(array $values): static
    {
        $this->denyList = $values;
        return $this;
    }

    /**
     * @param list<string> $values
     * @return static
     */
    public function allowList(array $values): static
    {
        $this->allowList = $values;
        return $this;
    }

    public function validate(): ValidationResult
    {
        $normalized = $this->sanitize($this->raw);

        // A lista de permissão vence tudo, inclusive o dígito verificador. O valor foi
        // aceito à força por quem chama, não provado como documento bem formado, então
        // nenhum metadado é extraído (extractMeta() supõe um formato já validado).
        if ($this->isAllowed($this->raw)) {
            return ValidationResult::valid($normalized, null);
        }

        if ($this->isDenied($this->raw)) {
            return ValidationResult::invalid(ReasonCode::Denied, $normalized);
        }

        $reason = $this->doValidate();

        if ($reason !== null) {
            return ValidationResult::invalid($reason, $normalized);
        }

        // Chegar aqui significa que doValidate() passou, então $normalized tem formato válido.
        return ValidationResult::valid($normalized, $this->extractMeta($normalized));
    }

    public function isValid(): bool
    {
        return $this->validate()->valid;
    }

    public function validateOrFail(): void
    {
        $result = $this->validate();

        if (!$result->valid) {
            /** @var ReasonCode $reason */
            $reason = $result->reason;
            throw new ValidationException($this->documentName(), $reason, $result->normalized);
        }
    }

    /**
     * Validação própria do documento.
     *
     * @return ReasonCode|null Null quando válido; senão, o motivo que se aplica
     *                         (respeitando a ordem de precedência de {@see ReasonCode}).
     */
    abstract protected function doValidate(): ?ReasonCode;

    /**
     * Identificador curto do tipo de documento, usado nas exceções
     * (por exemplo, "cpf", "cnpj"). Deve ser igual ao do pacote TypeScript.
     */
    abstract protected function documentName(): string;

    /**
     * Extrai metadados de um valor válido e normalizado.
     *
     * Padrão: nenhum metadado. Os validadores que tiram informação do próprio
     * número (UF, bandeira, tipo de chave e outros) sobrescrevem este método.
     */
    protected function extractMeta(string $normalized): ?DocumentMeta
    {
        return null;
    }

    /**
     * Normaliza um valor para comparação e validação.
     *
     * Padrão: remove todo caractere que não é dígito. Os validadores cujo formato
     * mantém letras (por exemplo, CNPJ alfanumérico, placa Mercosul) sobrescrevem este método.
     */
    protected function sanitize(string $value): string
    {
        return preg_replace('/\D/', '', $value) ?? '';
    }

    /**
     * Aplica a máscara canônica do documento a um valor já limpo.
     *
     * Padrão: sem máscara (documentos sem formato canônico de exibição). Os validadores
     * com máscara (CPF, CNPJ, CEP e outros) sobrescrevem este método e devem devolver a
     * entrada sem alteração quando ela não cabe na máscara (melhor esforço).
     */
    protected function mask(string $stripped): string
    {
        return $stripped;
    }

    /** A comparação com a lista de bloqueio ignora o formato: os dois lados são limpos antes. */
    protected function isDenied(string $value): bool
    {
        return in_array($this->sanitize($value), array_map($this->sanitize(...), $this->denyList), true);
    }

    /** A comparação com a lista de permissão ignora o formato: os dois lados são limpos antes. */
    protected function isAllowed(string $value): bool
    {
        return in_array($this->sanitize($value), array_map($this->sanitize(...), $this->allowList), true);
    }
}
