<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BR;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\BR\Internal\CpfChecksum;
use Stdnum\BR\Internal\CpfFaker;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Brazilian CPF: nine decimal body digits and two sequential MOD11 controls.
 * Bare or complete NNN.NNN.NNN-NN presentation; significant zeros are retained.
 * No demographics, location, holder identity, assignment or status are inferred.
 * [CORROBORATED:br-cpf-repeated-digits] Federal validation guidance excludes
 * eleven identical digits; the issuer-specific evidence gap remains explicit.
 * Sources, rules and personal-identifier risks: docs/reference/br.md#br-cpf-provenance.
 *
 * @link https://normas.receita.fazenda.gov.br/sijut2consulta/link.action?idAto=135611 CPF identity
 * @link https://sped.rfb.gov.br/arquivo/download/7959 RFB e-Financeira CPF controls
 * @link https://www.sirc.gov.br/guias/guias-e-tutoriais-complementares-sirc/acompanhamentos-sirc/tutorial-para-a-analise-de-cpfs-irregulares/ Repeated-digit CPF validation
 */
#[NumberType(iso: Iso::BR, kind: Kind::Person, name: 'Brazilian individual taxpayer register number', localName: 'Cadastro de Pessoas Físicas', abbreviation: 'CPF', additionalKinds: [Kind::Tax], id: 'br.cpf')]
final readonly class Cpf implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidCpfException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                if (preg_match('/\A[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2}\z/D', $normalized) !== 1) {
                    throw InvalidCpfException::invalidFormat($normalized);
                }
                $normalized = str_replace(['.', '-'], '', $normalized);
            }
            if (strlen($normalized) !== 11) {
                throw InvalidCpfException::invalidLength($normalized);
            }
            if ($normalized === str_repeat($normalized[0], 11)) {
                throw InvalidCpfException::invalidComponent($normalized);
            }
            if (CpfChecksum::digits(substr($normalized, 0, 9)) !== substr($normalized, 9)) {
                throw InvalidCpfException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidCpfException $exception) {
            throw $exception->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidCpfException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value): bool
    {
        return self::tryParse($value) !== null;
    }

    public static function check(#[\SensitiveParameter] string $value): ?InvalidReason
    {
        try {
            new self($value);

            return null;
        } catch (InvalidCpfException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Synthetic controls only; now is ignored without inspection. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(CpfFaker::build(Fake::rng($seed)));
    }

    public function getBody(): string
    {
        return substr($this->value, 0, 9);
    }

    public function getCheckDigits(): string
    {
        return substr($this->value, 9);
    }

    public function value(): string
    {
        return $this->value;
    }

    /** Fiscal region of the address given at initial registration. No current location is implied. */
    public function fiscalRegionCode(): string
    {
        return $this->value()[8];
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] CpfFormat $format = CpfFormat::Raw): string
    {
        return match ($format) {
            CpfFormat::Raw => $this->value,
            CpfFormat::Masked => Mask::window($this->value, 1, 9),
            CpfFormat::Separated => substr($this->value, 0, 3).'.'.substr($this->value, 3, 3).'.'.substr($this->value, 6, 3).'-'.$this->getCheckDigits(),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
