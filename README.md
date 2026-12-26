<p align="center">
  <a href="https://capibr.github.io/bibliotecas/core"><img src="https://raw.githubusercontent.com/capibr/.github/main/assets/brand/logo.svg" width="96" alt="Capi, a capivara da Capibr"></a>
</p>

<h1 align="center">capibr/core</h1>

<p align="center">
  <strong>Base compartilhada dos pacotes Capibr para PHP.</strong><br>
  Offline, sem dependências de terceiros e com a mesma base em TypeScript, Python e Java.
</p>

<p align="center">
  <a href="https://packagist.org/packages/capibr/core"><img src="https://img.shields.io/packagist/v/capibr/core?style=flat-square&color=1F9D55&label=packagist" alt="Versão no Packagist"></a>
  <a href="https://github.com/capibr/br/actions/workflows/ci.yml"><img src="https://img.shields.io/github/actions/workflow/status/capibr/br/ci.yml?branch=main&style=flat-square&label=CI" alt="CI"></a>
  <a href="https://github.com/capibr/br/actions/workflows/ci.yml"><img src="https://img.shields.io/badge/cobertura-100%25-1F9D55?style=flat-square" alt="Cobertura 100%"></a>
  <a href="https://www.php.net"><img src="https://img.shields.io/packagist/dependency-v/capibr/core/php?style=flat-square&color=15402A&label=php" alt="PHP"></a>
  <a href="https://github.com/capibr/br/blob/main/packages/php/core/LICENSE"><img src="https://img.shields.io/badge/licen%C3%A7a-MIT-0E2A1B?style=flat-square" alt="Licença MIT"></a>
</p>

<p align="center">
  <a href="https://capibr.github.io/bibliotecas/core"><b>Documentação</b></a> ·
  <a href="https://github.com/capibr/br/tree/main/packages/js/core">TypeScript</a> ·
  <a href="https://github.com/capibr/br/tree/main/packages/python/core">Python</a> ·
  <a href="https://github.com/capibr/br/tree/main/packages/java/core">Java</a>
</p>

<br>

Você só precisa dela diretamente para escrever um validador novo; os pacotes de documento (como
[`capibr/cpf`](https://github.com/capibr/br/tree/main/packages/php/cpf)) já a instalam como
dependência.

## Instalação

```sh
composer require capibr/core
```

PHP 8.3 ou mais recente, sem dependências.

## Uso

Um validador estende `AbstractValidatableDocument` e implementa `doValidate()`, que devolve
`null` quando o valor é válido ou o `ReasonCode` que se aplica:

```php
use Capibr\Core\Contracts\AbstractValidatableDocument;
use Capibr\Core\Contracts\ReasonCode;

final class LicensePlate extends AbstractValidatableDocument
{
    protected function documentName(): string
    {
        return 'license-plate';
    }

    protected function doValidate(): ?ReasonCode
    {
        return strlen($this->strip()) === 7 ? null : ReasonCode::WrongLength;
    }
}

(new LicensePlate('ABC-1234'))->validate()->reason; // ReasonCode::WrongLength
```

A classe base cuida das listas de permissão e de bloqueio, de `isValid()`, de
`validateOrFail()` e da montagem do resultado.

## API

Tudo no namespace `Capibr\Core`:

| Classe                                  | O que é                                                                                                                          |
| --------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `Contracts\AbstractValidatableDocument` | Base dos validadores: `validate()`, `isValid()`, `validateOrFail()`, `allowList()`, `denyList()`, `raw()`, `strip()`, `format()` |
| `Contracts\ValidatableDocument`         | O contrato que a classe base implementa                                                                                          |
| `Contracts\ReasonCode`                  | Enum dos códigos de motivo: `invalid_format`, `wrong_length`, `bad_check_digit`, `unknown_uf`, `known_invalid`, `denied`         |
| `Contracts\ValidationResult`            | `valid`, `reason`, `normalized` e `meta`, somente leitura                                                                        |
| `Contracts\DocumentMeta`                | Os metadados (`uf`, `type`, `brand`, `keyType`, `isHeadOffice`, `isAlphanumeric`, `pattern`)                                     |
| `Exceptions\ValidationException`        | Lançada por `validateOrFail()`, com `document`, `reason` e `normalized`                                                          |
| `Support\Random`                        | `randomInt()` e `randomDigits()` para os geradores de documentos de teste (usa `random_int()`)                                   |
| `Support\Uf`                            | `Uf::normalize()`, a regra de UF de todos os pacotes (abaixo), e `Uf::ALL`, as 27 siglas em ordem alfabética                     |

O que uma subclasse pode sobrescrever: `doValidate()` e `documentName()` (obrigatórios),
`extractMeta()`, `sanitize()` (por padrão tira tudo o que não é dígito) e `mask()` (por padrão
não aplica máscara).

`Uf::normalize($value)` lê a sigla de um estado como todo pacote que recebe uma UF (`ie`,
`holidays`, `business-days`, `ddd`, `rg`, `ibge`, `fake-data`): tira das pontas só espaço,
tabulação, quebra de linha, retorno de carro, NUL e tabulação vertical (o que o `trim()` do PHP
tira), põe em maiúscula só as letras ASCII e exige uma das 27 UFs; devolve a sigla, ou `null` quando
o valor não indica estado. Assim `' sp '` vale `'SP'`, mas `'S P'`, uma sigla com espaço sem quebra
(U+00A0) e `'ＳＰ'` (letras de largura total) não valem. `holidays` não depende do core e repete a
mesma regra.

## Licença

[MIT](https://github.com/capibr/br/blob/main/packages/php/core/LICENSE) · Parte da
[Capibr](https://github.com/capibr), ferramentas abertas para o que só existe no Brasil.
