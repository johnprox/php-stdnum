<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CH;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\CH\Internal\UidCheckDigit;
use Stdnum\CH\Internal\UidFaker;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Swiss enterprise UID: CHE, eight body digits and a modulo-11 control digit.
 * Accepts compact CHE######### or the official CHE-###.###.### presentation,
 * ASCII case-insensitive CHE and outer ASCII SP/HT/LF/CR/VT/FF only.
 * Canonical text retains CHE and all nine digits, including leading zeros.
 *
 * The complete historical eCH equation is repeated by contemporary technical
 * witnesses. Universal BFS adoption across all issuance periods is unresolved.
 * [CORROBORATED:ch-uid-checksum-applicability]
 * A global historical leading-zero ban is not established; accepting those
 * checksum-correct strings is structural policy, not evidence of issuance.
 * [UNSOURCED:ch-uid-leading-zero-domain]
 *
 * Company denotes enterprise identification, not a holder's legal form.
 * Parsing proves neither assignment, existence, active status nor VAT capacity.
 * Explicit VAT context is supported separately by Vat; it is not inferred here.
 * ADM, BUR and historical CH-ID remain separate coverage gaps.
 *
 * Rules, sources and limitations: docs/reference/ch.md#ch-uid-provenance
 *
 * @link https://www.bfs.admin.ch/de/unternehmensidentifikation-uid BFS — UID identity
 * @link https://www.fedlex.admin.ch/eli/cc/2011/81/de UIDV, article 5 — composition
 * @link https://www.ech.ch/de/ech/ech-0097/5.2.0 Historical full equation, withdrawn 2024-03-20
 * @link https://www.ech.ch/de/ech/ech-0108/6.0.0 Current UID exchange structure and modulo 11
 * @link https://swissdec.ch/document/share/503/1e663857-6454-4bc0-b140-617bd088adde Swissdec KLE 2.0 (2026-03-06), Figure 5.3
 */
#[NumberType(
    iso: Iso::CH,
    kind: Kind::Company,
    name: 'Swiss enterprise UID',
    localName: 'Unternehmens-Identifikationsnummer / IDE / IDI',
    abbreviation: 'UID',
    id: 'ch.uid',
)]
final readonly class Uid implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidUidException::inputTooLarge($value);
            }

            $normalized = trim($value, " \t\n\r\v\f");

            if (preg_match('/\A[Cc][Hh][Ee]([0-9]*)\z/', $normalized, $parts) === 1) {
                $digits = $parts[1];
            } elseif (preg_match('/\A[Cc][Hh][Ee]-([0-9]+)\.([0-9]+)\.([0-9]+)\z/', $normalized, $parts) === 1) {
                $digits = $parts[1].$parts[2].$parts[3];
                if (strlen($digits) === 9 && (strlen($parts[1]) !== 3 || strlen($parts[2]) !== 3 || strlen($parts[3]) !== 3)) {
                    throw InvalidUidException::invalidFormat($normalized);
                }
            } else {
                throw InvalidUidException::invalidFormat($normalized);
            }

            if (strlen($digits) !== 9) {
                throw InvalidUidException::invalidLength($normalized);
            }
            if (UidCheckDigit::calculate(substr($digits, 0, 8)) !== (int) $digits[8]) {
                throw InvalidUidException::invalidChecksum($normalized);
            }

            $this->value = 'CHE'.$digits;
        } catch (InvalidUidException $e) {
            throw $e->forInput($value);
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
        } catch (InvalidUidException) {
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
        } catch (InvalidUidException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Finite structural generation in the current nonzero-leading eCH subset.
     * Now is ignored. No reservation, non-issuance, uniqueness, registered
     * business, active UID or VAT-registration guarantee is supplied.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return new static(UidFaker::build(Fake::rng($seed)));
    }

    /** Structural VAT representation only. Registration is independent. */
    public function toVat(): Vat
    {
        return new Vat($this->value.'MWST');
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(UidFormat $format = UidFormat::Raw): string
    {
        return match ($format) {
            UidFormat::Raw => $this->value,
            UidFormat::Masked => Mask::window($this->value, 4, 7),
            UidFormat::Separated => 'CHE-'.substr($this->value, 3, 3).'.'.substr($this->value, 6, 3).'.'.substr($this->value, 9, 3),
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
