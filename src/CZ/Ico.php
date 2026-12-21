<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CZ;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\CZ\Internal\IcoChecksum;
use Stdnum\CZ\Internal\IcoFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Czech IČO: eight ASCII digits, including historically nonconforming controls.
 * hasValidChecksum() diagnoses the ordinary ADDO control without asserting issue
 * date or allocation. The ROS authority explicitly records historical exceptions
 * without an exhaustive identifying predicate. No registration/status lookup.
 * [UNSOURCED:cz-ico-historical-shapes] All eight-digit shapes are accepted;
 * checksum failure cannot distinguish a typo from an old issued identity.
 * Sources, rules and limitations: docs/reference/cz.md#cz-ico-provenance.
 *
 * @link https://www.szrcr.cz/images/dokumenty/ROS/Pr%CC%8Cipojeni%CC%81_Ais_editoru%CC%8A_ROS_k_syste%CC%81mu_za%CC%81kladni%CC%81ch_registru%CC%8A.pdf ROS sections2.1.1 and2.1.5
 * @link https://web.archive.org/web/20261004201334id_/https://mf.gov.cz/assets/attachments/2026-06-12_Katalog-datovych-prvku-1pol-2026.pdf#page=7 MF AA0017, IČO (June 2026, archived)
 */
#[NumberType(iso: Iso::CZ, kind: Kind::Company, name: 'Czech identification number', localName: 'identifikační číslo osoby', abbreviation: 'IČO', id: 'cz.ico')]
final readonly class Ico implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidIcoException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidIcoException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8) {
                throw InvalidIcoException::invalidLength($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidIcoException $exception) {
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
        } catch (InvalidIcoException) {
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
        } catch (InvalidIcoException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Synthetic structure/control only; the clock is ignored without inspection. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(IcoFaker::build(Fake::rng($seed)));
    }

    /** Ordinary control equation only; false does not disprove historical issuance. */
    public function hasValidChecksum(): bool
    {
        return IcoChecksum::digit($this->getBody()) === $this->getCheckDigit();
    }

    public function getBody(): string
    {
        return substr($this->value, 0, 7);
    }

    public function getCheckDigit(): string
    {
        return substr($this->value, 7);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] IcoFormat $format = IcoFormat::Raw): string
    {
        return match ($format) {
            IcoFormat::Raw => $this->value,
            IcoFormat::Masked => Mask::window($this->value),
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

    /** Historical IČO controls can fail the VAT predicate. */
    public function toVat(): ?Vat
    {
        return Vat::tryParse($this->value());
    }
}
