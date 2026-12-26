<?php

declare(strict_types=1);

use Capibr\Core\Contracts\DocumentMeta;
use Capibr\Core\Contracts\ReasonCode;
use Capibr\Core\Contracts\ValidationResult;
use Capibr\Core\Exceptions\ValidationException;

describe(ReasonCode::class, function () {
    it('holds the six stable codes shared with TypeScript', function () {
        expect(array_map(fn (ReasonCode $c): string => $c->value, ReasonCode::cases()))->toBe([
            'invalid_format',
            'wrong_length',
            'bad_check_digit',
            'unknown_uf',
            'known_invalid',
            'denied',
        ]);
    });
});

describe(DocumentMeta::class, function () {
    it('defaults every field to null', function () {
        expect(get_object_vars(new DocumentMeta()))->toBe([
            'uf' => null,
            'type' => null,
            'brand' => null,
            'keyType' => null,
            'isHeadOffice' => null,
            'isAlphanumeric' => null,
            'pattern' => null,
        ]);
    });

    it('keeps every field that is given', function () {
        $meta = new DocumentMeta(
            uf: 'SP',
            type: 'definitive',
            brand: 'visa',
            keyType: 'email',
            isHeadOffice: true,
            isAlphanumeric: false,
            pattern: 'mercosul',
        );

        expect(get_object_vars($meta))->toBe([
            'uf' => 'SP',
            'type' => 'definitive',
            'brand' => 'visa',
            'keyType' => 'email',
            'isHeadOffice' => true,
            'isAlphanumeric' => false,
            'pattern' => 'mercosul',
        ]);
    });
});

describe(ValidationResult::class, function () {
    it('valid() builds a valid result with optional meta', function () {
        $meta = new DocumentMeta(uf: 'MT');
        $result = ValidationResult::valid('123', $meta);

        expect($result->valid)->toBeTrue()
            ->and($result->reason)->toBeNull()
            ->and($result->normalized)->toBe('123')
            ->and($result->meta)->toBe($meta)
            ->and(ValidationResult::valid('123')->meta)->toBeNull();
    });

    it('invalid() builds an invalid result with no meta', function () {
        $result = ValidationResult::invalid(ReasonCode::WrongLength, '12');

        expect($result->valid)->toBeFalse()
            ->and($result->reason)->toBe(ReasonCode::WrongLength)
            ->and($result->normalized)->toBe('12')
            ->and($result->meta)->toBeNull();
    });

    it('the constructor defaults meta to null', function () {
        expect((new ValidationResult(false, ReasonCode::Denied, 'x'))->meta)->toBeNull();
    });
});

describe(ValidationException::class, function () {
    it('carries the document, the reason and the normalized value', function () {
        $e = new ValidationException('cpf', ReasonCode::WrongLength, '123');

        expect($e)->toBeInstanceOf(RuntimeException::class)
            ->and($e->getMessage())->toBe('cpf: wrong_length')
            ->and($e->document)->toBe('cpf')
            ->and($e->reason)->toBe(ReasonCode::WrongLength)
            ->and($e->normalized)->toBe('123');
    });
});
