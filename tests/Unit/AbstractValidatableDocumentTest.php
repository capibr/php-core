<?php

declare(strict_types=1);

use Capibr\Core\Contracts\AbstractValidatableDocument;
use Capibr\Core\Contracts\DocumentMeta;
use Capibr\Core\Contracts\ReasonCode;
use Capibr\Core\Contracts\ValidatableDocument;
use Capibr\Core\Exceptions\ValidationException;

/**
 * Monta um documento anônimo cujo resultado de domínio é fixado em $reason
 * (null = válido; senão, o motivo devolvido por doValidate()).
 *
 * `sanitize()` é sobrescrito pela identidade para que os testes das listas
 * usem tokens simples não numéricos ('x', 'foo') sem que sejam removidos.
 */
function makeDoc(string $raw, ?ReasonCode $reason): AbstractValidatableDocument
{
    return new class ($raw, $reason) extends AbstractValidatableDocument {
        public function __construct(string $value, private ?ReasonCode $reason)
        {
            parent::__construct($value);
        }

        protected function documentName(): string
        {
            return 'test';
        }

        protected function sanitize(string $value): string
        {
            return $value;
        }

        protected function doValidate(): ?ReasonCode
        {
            return $this->reason;
        }
    };
}

describe(AbstractValidatableDocument::class, function () {

    it('returns raw value unchanged', function () {
        expect(makeDoc('  X-123  ', null)->raw())->toBe('  X-123  ');
    });

    it('validate() calls domain logic when lists are empty', function () {
        expect(makeDoc('ok', null)->validate()->valid)->toBeTrue()
            ->and(makeDoc('nope', ReasonCode::BadCheckDigit)->validate()->valid)->toBeFalse();
    });

    it('validate() surfaces the domain reason on failure', function () {
        expect(makeDoc('nope', ReasonCode::WrongLength)->validate()->reason)->toBe(ReasonCode::WrongLength);
    });

    it('isValid() is a boolean shortcut for validate().valid', function () {
        expect(makeDoc('ok', null)->isValid())->toBeTrue()
            ->and(makeDoc('nope', ReasonCode::BadCheckDigit)->isValid())->toBeFalse();
    });

    it('validate() returns valid when raw is allow-listed (short-circuit)', function () {
        expect(makeDoc('x', ReasonCode::BadCheckDigit)->allowList(['x'])->validate()->valid)->toBeTrue();
    });

    it('validate() returns denied when raw is deny-listed (short-circuit)', function () {
        $result = makeDoc('y', null)->denyList(['y'])->validate();
        expect($result->valid)->toBeFalse()
            ->and($result->reason)->toBe(ReasonCode::Denied);
    });

    it('allow list takes precedence over deny list when both contain raw', function () {
        expect(makeDoc('z', ReasonCode::BadCheckDigit)->denyList(['z'])->allowList(['z'])->validate()->valid)->toBeTrue();
    });

    it('matches deny/allow list after sanitizing both sides (format-agnostic)', function () {
        // O sanitize padrão remove o que não é dígito, então a entrada com máscara casa com um
        // item sem máscara da lista.
        $Doc = new class ('529.982.247-25') extends AbstractValidatableDocument {
            protected function documentName(): string
            {
                return 'test';
            }

            protected function doValidate(): ?ReasonCode
            {
                return ReasonCode::BadCheckDigit;
            }
        };

        expect($Doc->allowList(['52998224725'])->validate()->valid)->toBeTrue();

        $denied = new class ('52998224725') extends AbstractValidatableDocument {
            protected function documentName(): string
            {
                return 'test';
            }

            protected function doValidate(): ?ReasonCode
            {
                return null;
            }
        };

        expect($denied->denyList(['529.982.247-25'])->validate()->reason)->toBe(ReasonCode::Denied);
    });

    it('validateOrFail() returns void when value is valid', function () {
        expect(makeDoc('ok', null)->validateOrFail())->toBeNull();
    });

    it('validateOrFail() throws ValidationException carrying document + reason + normalized', function () {
        try {
            makeDoc('bad', ReasonCode::BadCheckDigit)->validateOrFail();
            test()->fail('expected ValidationException');
        } catch (ValidationException $e) {
            expect($e->document)->toBe('test')
                ->and($e->reason)->toBe(ReasonCode::BadCheckDigit)
                ->and($e->normalized)->toBe('bad')
                ->and($e->getMessage())->toBe('test: bad_check_digit');
        }
    });

    it('validateOrFail() returns void when raw is allow-listed', function () {
        expect(makeDoc('white', ReasonCode::BadCheckDigit)->allowList(['white'])->validateOrFail())->toBeNull();
    });

    it('validateOrFail() throws when raw is deny-listed even if domain would pass', function () {
        expect(fn () => makeDoc('black', null)->denyList(['black'])->validateOrFail())
            ->toThrow(ValidationException::class, 'test: denied');
    });

    it('deny/allow lists are chainable and override previous values', function () {
        $Doc = makeDoc('foo', ReasonCode::BadCheckDigit);

        // o encadeamento devolve a mesma instância
        $same = $Doc->denyList(['a', 'b'])->allowList(['foo']);
        expect($same)->toBe($Doc);

        // lista de permissão definida por último: válido
        expect($Doc->validate()->valid)->toBeTrue();

        // sobrescreve a lista de permissão: foo sai dela
        $Doc->allowList([]);
        expect($Doc->validate()->valid)->toBeFalse();

        // uma lista de bloqueio com foo: inválido, diga o que disser o domínio
        $Doc->denyList(['foo']);
        expect($Doc->validate()->valid)->toBeFalse();
    });

    it('lists that do not hold the value change nothing', function () {
        expect(makeDoc('a', null)->denyList(['b'])->isValid())->toBeTrue()
            ->and(makeDoc('a', ReasonCode::BadCheckDigit)->allowList(['b'])->isValid())->toBeFalse();
    });

    it('compares list entries strictly, so numeric strings never match loosely', function () {
        // '1' == '01' e '1' == '1.0' na comparação frouxa; uma lista não deve casar com eles.
        expect(makeDoc('1', ReasonCode::BadCheckDigit)->allowList(['01', '1.0'])->isValid())->toBeFalse()
            ->and(makeDoc('1', null)->denyList(['01', '1.0'])->isValid())->toBeTrue();
    });

    it('validate() returns the full result shape', function () {
        $valid = makeDoc('ok', null)->validate();
        expect($valid->valid)->toBeTrue()
            ->and($valid->reason)->toBeNull()
            ->and($valid->normalized)->toBe('ok')
            ->and($valid->meta)->toBeNull();

        $denied = makeDoc('y', null)->denyList(['y'])->validate();
        expect($denied->normalized)->toBe('y')
            ->and($denied->meta)->toBeNull();

        $allowed = makeDoc('x', ReasonCode::BadCheckDigit)->allowList(['x'])->validate();
        expect($allowed->reason)->toBeNull()
            ->and($allowed->normalized)->toBe('x')
            ->and($allowed->meta)->toBeNull();
    });

    it('default sanitize() keeps only digits and default mask() is the identity', function () {
        $doc = new class (' 52a9.98-2 ') extends AbstractValidatableDocument {
            protected function documentName(): string
            {
                return 'digits';
            }

            protected function doValidate(): ?ReasonCode
            {
                return null;
            }
        };

        expect($doc->strip())->toBe('529982')
            ->and($doc->format())->toBe('529982')
            ->and($doc->validate()->normalized)->toBe('529982')
            ->and($doc->validate()->meta)->toBeNull();
    });

    it('uses a subclass extractMeta() and mask()', function () {
        $doc = new class ('1-2-3') extends AbstractValidatableDocument {
            protected function documentName(): string
            {
                return 'meta';
            }

            protected function doValidate(): ?ReasonCode
            {
                return null;
            }

            protected function extractMeta(string $normalized): DocumentMeta
            {
                return new DocumentMeta(type: 'len-' . strlen($normalized));
            }

            protected function mask(string $stripped): string
            {
                return '<' . $stripped . '>';
            }
        };

        expect($doc->validate()->meta?->type)->toBe('len-3')
            ->and($doc->format())->toBe('<123>')
            ->and($doc->strip())->toBe('123');
    });

    it('can be used through the ValidatableDocument contract', function () {
        expect(makeDoc('ok', null))->toBeInstanceOf(ValidatableDocument::class);
    });
});
