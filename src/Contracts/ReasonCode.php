<?php

declare(strict_types=1);

namespace Capibr\Core\Contracts;

/**
 * Machine-readable reason a validation failed.
 *
 * Stable, language-independent codes (snake_case string values) intended for
 * programmatic handling and as i18n message keys; never localize the code
 * itself. The string values are identical in the TypeScript package and are
 * asserted by the cross-language parity suite (spec/ at the repository root).
 *
 * The cases are listed in the order of spec/schema/reasons.json. When more than one
 * could apply, the result is deterministic and identical in both languages:
 *
 * 1. The caller's lists come first: an allow-listed value is valid and a deny-listed
 *    one is {@see self::Denied}, whatever the checks below would say. (In TypeScript a
 *    non-string input is {@see self::InvalidFormat} before the lists; PHP's string type
 *    rules that input out.)
 * 2. Then each validator runs its own checks and reports the first that fails. A
 *    document may order them as its rule needs (CPF checks {@see self::KnownInvalid}
 *    before the check digits, which every all-same-digit CPF happens to satisfy).
 *
 * @api
 */
enum ReasonCode: string
{
    /** Characters or shape are wrong (non-digits, bad separators, wrong charset). */
    case InvalidFormat = 'invalid_format';

    /** Right character class, wrong number of characters. */
    case WrongLength = 'wrong_length';

    /** Shape and length are fine, but the check digit(s) do not verify. */
    case BadCheckDigit = 'bad_check_digit';

    /** The referenced UF (state) is not a valid Brazilian federative unit. */
    case UnknownUf = 'unknown_uf';

    /** A reserved sequence that is never issued (e.g., 111.111.111-11). */
    case KnownInvalid = 'known_invalid';

    /** The value matched a user-provided deny list. */
    case Denied = 'denied';
}
