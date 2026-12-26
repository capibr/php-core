<?php

declare(strict_types=1);

namespace Capibr\Core\Contracts;

/**
 * Motivo legível por máquina de uma validação que falhou.
 *
 * Códigos estáveis e independentes de idioma (valores string em snake_case),
 * feitos para tratamento no código e como chaves de mensagens de i18n; nunca
 * traduza o código em si. Os valores são idênticos no pacote TypeScript e são
 * conferidos pela suíte de paridade entre linguagens (spec/ na raiz do repositório).
 *
 * Os casos seguem a ordem de spec/schema/reasons.json. Quando mais de um poderia
 * valer, o resultado é determinístico e igual em todas as linguagens:
 *
 * 1. As listas de quem chama vêm primeiro: um valor da lista de permissão é válido e
 *    um da lista de bloqueio é {@see self::Denied}, diga o que disserem as verificações
 *    abaixo. (No TypeScript, uma entrada que não é string é {@see self::InvalidFormat}
 *    antes das listas; o tipo string do PHP descarta essa entrada.)
 * 2. Depois, cada validador roda as próprias verificações e informa a primeira que
 *    falha. Um documento pode ordená-las como sua regra pede (o CPF verifica
 *    {@see self::KnownInvalid} antes dos dígitos verificadores, que todo CPF de
 *    dígitos todos iguais acaba satisfazendo).
 *
 * @api
 */
enum ReasonCode: string
{
    /** Caracteres ou formato errados (não dígitos, separadores errados, conjunto de caracteres errado). */
    case InvalidFormat = 'invalid_format';

    /** Classe de caracteres certa, quantidade de caracteres errada. */
    case WrongLength = 'wrong_length';

    /** Formato e tamanho certos, mas o(s) dígito(s) verificador(es) não confere(m). */
    case BadCheckDigit = 'bad_check_digit';

    /** A UF referida não é uma unidade federativa brasileira válida. */
    case UnknownUf = 'unknown_uf';

    /** Sequência reservada que nunca é emitida (por exemplo, 111.111.111-11). */
    case KnownInvalid = 'known_invalid';

    /** O valor está numa lista de bloqueio informada por quem chama. */
    case Denied = 'denied';
}
