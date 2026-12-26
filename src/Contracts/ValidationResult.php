<?php

declare(strict_types=1);

namespace Capibr\Core\Contracts;

/**
 * Resultado completo de uma validação.
 *
 * Devolvido por {@see ValidatableDocument::validate()}. No sucesso, {@see $valid}
 * é true, {@see $reason} é null e {@see $meta} pode trazer metadados extraídos.
 * Na falha, {@see $valid} é false e {@see $reason} guarda a causa legível por
 * máquina. {@see $normalized} sempre traz a forma canônica limpa da entrada,
 * válida ou não.
 *
 * Espelha o objeto `ValidationResult` do TypeScript, para paridade.
 *
 * @api
 */
final readonly class ValidationResult
{
    public function __construct(
        public bool $valid,
        public ?ReasonCode $reason,
        public string $normalized,
        public ?DocumentMeta $meta = null,
    ) {
    }

    /** Construtor de conveniência para um resultado válido. */
    public static function valid(string $normalized, ?DocumentMeta $meta = null): self
    {
        return new self(true, null, $normalized, $meta);
    }

    /** Construtor de conveniência para um resultado inválido. */
    public static function invalid(ReasonCode $reason, string $normalized): self
    {
        return new self(false, $reason, $normalized, null);
    }
}
