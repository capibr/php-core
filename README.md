# capibr/core

Base compartilhada dos pacotes Capibr para PHP. Você só precisa dela diretamente se for
escrever um validador novo; os pacotes de documento (como [`capibr/cpf`](../cpf)) já a
instalam como dependência.

O que tem aqui (namespace `Capibr\Core`):

- `Contracts\ReasonCode`: enum com os códigos estáveis de motivo (`invalid_format`,
  `wrong_length`, `bad_check_digit`, `unknown_uf`, `known_invalid`, `denied`).
- `Contracts\ValidationResult` e `Contracts\DocumentMeta`.
- `Contracts\ValidatableDocument` (contrato) e `Contracts\AbstractValidatableDocument` (classe
  base com `validate()`, `isValid()`, `validateOrFail()`, `allowList()`, `denyList()`,
  `raw()`, `strip()` e `format()`).
- `Exceptions\ValidationException`, lançada por `validateOrFail()`.
- `Support\Random::randomInt()` e `Support\Random::randomDigits()`, usados pelos geradores de
  documentos de teste.

## Instalação

```sh
composer require capibr/core
```

PHP 8.3 ou mais recente, sem dependências.

## Uso

```php
use Capibr\Core\Contracts\AbstractValidatableDocument;
use Capibr\Core\Contracts\ReasonCode;

final class Placa extends AbstractValidatableDocument
{
    protected function documentName(): string
    {
        return 'placa';
    }

    protected function doValidate(): ?ReasonCode
    {
        return strlen($this->strip()) === 7 ? null : ReasonCode::WrongLength;
    }
}

(new Placa('ABC-1234'))->validate()->reason; // ReasonCode::WrongLength
```

## Licença

MIT
