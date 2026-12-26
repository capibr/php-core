<?php

declare(strict_types=1);

namespace Capibr\Core\Exceptions;

use Capibr\Core\Contracts\ReasonCode;

/**
 * Exceção raiz de todos os erros de validação. Capture esta para tratar
 * qualquer falha vinda de um validador da Capibr.
 *
 * Carrega contexto estruturado (o tipo de documento, o {@see ReasonCode}
 * legível por máquina e a entrada normalizada) para quem chama decidir no
 * código em vez de interpretar o texto da mensagem.
 *
 * @api
 */
class ValidationException extends \RuntimeException
{
    public function __construct(
        public readonly string $document,
        public readonly ReasonCode $reason,
        public readonly string $normalized,
    ) {
        parent::__construct("{$document}: {$reason->value}");
    }
}
