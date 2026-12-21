<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CH;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Explicit Swiss VAT context: the declared VAT UID plus MWST, TVA or IVA.
 * Canonical text uses CHE, all nine digits and MWST, irrespective of input language.
 * Compact, official dotted and official spaced layouts are accepted. Intact tokens
 * are ASCII case-insensitive; only outer ASCII SP/HT/LF/CR/VT/FF is trimmed.
 *
 * A suffix is required because this parser has no external invoice-field context.
 * That policy does not declare every suffixless invoice legally invalid.
 * The VAT UID may differ from the holder's own UID for branches or VAT groups;
 * no holder association, assignment, current registration or right to charge VAT
 * follows from structure. The existing UID historical checksum applicability and
 * broader leading-zero acceptance limits apply unchanged to the declared core.
 * [CORROBORATED:ch-vat-checksum-applicability]
 * [UNSOURCED:ch-vat-leading-zero-domain]
 *
 * Rules, sources and limitations: docs/reference/ch.md#ch-vat-provenance
 *
 * @link https://www.estv.admin.ch/de/unternehmens-identifikationsnummer-uid ESTV — VAT identity, suffixes and presentations
 * @link https://www.bfs.admin.ch/de/unternehmensidentifikation-uid BFS — technical documentation and VAT UID distinction
 * @link https://www.ech.ch/de/ech/ech-0097/5.2.0 Historical UID formation, withdrawn 2024-03-20
 * @link https://www.ech.ch/de/ech/ech-0108/6.0.0 Current UID exchange shape and modulo 11
 */
#[NumberType(
    iso: Iso::CH,
    kind: Kind::Vat,
    name: 'Swiss VAT identifier',
    localName: 'Mehrwertsteuernummer / TVA / IVA',
    abbreviation: 'MWST',
    id: 'ch.vat',
)]
final readonly class Vat implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = strtoupper(trim($value, " \t\n\r\v\f"));
            if (preg_match('/\ACHE([0-9]*) ?(?:MWST|TVA|IVA)\z/D', $normalized, $parts) === 1) {
                $digits = $parts[1];
            } elseif (preg_match('/\ACHE-([0-9]+)\.([0-9]+)\.([0-9]+) ?(?:MWST|TVA|IVA)\z/D', $normalized, $parts) === 1
                || preg_match('/\ACHE ([0-9]+) ([0-9]+) ([0-9]+) (?:MWST|TVA|IVA)\z/D', $normalized, $parts) === 1) {
                $digits = $parts[1].$parts[2].$parts[3];
                if (strlen($digits) === 9 && (strlen($parts[1]) !== 3 || strlen($parts[2]) !== 3 || strlen($parts[3]) !== 3)) {
                    throw InvalidVatException::invalidFormat($normalized);
                }
            } else {
                throw InvalidVatException::invalidFormat($normalized);
            }

            if (strlen($digits) !== 9) {
                throw InvalidVatException::invalidLength($normalized);
            }
            // Reuse UID validation without retaining or chaining its exception.
            if (Uid::check('CHE'.$digits) !== null) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = 'CHE'.$digits.'MWST';
        } catch (InvalidVatException $e) {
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
        } catch (InvalidVatException) {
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
        } catch (InvalidVatException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Structural VAT-context specimen using exactly one UID Faker call.
     * Its seed, ignored clock and global RNG behavior are preserved. Values may
     * coincide with issued identifiers; assignment, non-issuance, reservation,
     * uniqueness and VAT registration are not guaranteed.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return new static(Uid::fake(seed: $seed, now: $now)->value().'MWST');
    }

    /** Drop the language-specific VAT suffix and retain the enterprise identifier. */
    public function toUid(): Uid
    {
        return new Uid(substr($this->value, 0, -4));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($this->value, 4, 7),
            VatFormat::Separated => 'CHE-'.substr($this->value, 3, 3).'.'.substr($this->value, 6, 3).'.'.substr($this->value, 9, 3).' MWST',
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
