<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NO;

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
use Stdnum\NO\Internal\OrganisationCheckDigit;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Modern Norwegian VAT-context identifier: the organisation number plus MVA.
 * The caller must supply the MVA marker. Optional NO and explanatory (VAT)
 * are presentation; the canonical value preserves nine digits and uppercase MVA.
 * Intact tokens are ASCII case-insensitive; only SP/HT/LF/CR/VT/FF may group digits.
 *
 * A valid structure proves neither issuance nor current VAT registration, holder
 * identity, legal form or eligibility to charge VAT. Bare organisation numbers
 * belong to Organisasjonsnummer. Historical eight-digit VAT identifiers remain
 * outside this modern scope; no historical conversion is inferred.
 *
 * Rules, sources and grades: docs/reference/no.md#no-vat-provenance
 *
 * @link https://www.brreg.no/om-oss/registrene-vare/om-enhetsregisteret/organisasjonsnummeret/ Brreg — VAT and organisation-number numeric identity
 * @link https://info.altinn.no/starte-og-drive/drive-bedrift/juridiske-og-regulatoriske-krav/krav-til-informasjon-om-foretaket-pa-nettsider-og-forretningsdokumenter Altinn — MVA suffix and foreign-correspondence NO prefix
 * @link https://lovdata.no/dokument/NL/lov/2025-06-20-105 Enhetsregisterloven — section7-2, effective2026
 * @link https://www.skatteetaten.no/rettskilder/type/uttalelser/prinsipputtalelser/salgsdokumentets-innhold--merverdiavgift/ Skatteetaten — explanatory MVA(VAT) notation
 */
#[NumberType(
    iso: Iso::NO,
    kind: Kind::Vat,
    name: 'Norwegian VAT identifier',
    localName: 'organisasjonsnummer med MVA',
    abbreviation: 'MVA',
    id: 'no.vat',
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

            // Recognize the intact-token envelope before judging numeric width.
            // In particular, MVA alone is an empty payload, not a malformed token.
            if (preg_match('/\A[\x20\x09\x0A\x0D\x0B\x0C]*(?:NO[\x20\x09\x0A\x0D\x0B\x0C]*)?([0-9\x20\x09\x0A\x0D\x0B\x0C]*)MVA(?:[\x20\x09\x0A\x0D\x0B\x0C]*\(VAT\))?[\x20\x09\x0A\x0D\x0B\x0C]*\z/iD', $value, $parts) !== 1) {
                throw InvalidVatException::invalidFormat($value);
            }

            $core = str_replace([" ", "\t", "\n", "\r", "\v", "\f"], '', $parts[1]);
            if (strlen($core) !== 9) {
                throw InvalidVatException::invalidLength($core);
            }
            if (OrganisationCheckDigit::calculate(substr($core, 0, 8)) !== (int) $core[8]) {
                throw InvalidVatException::invalidChecksum($core);
            }

            $this->value = $core.'MVA';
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
     * A structural MVA specimen, using exactly the organisation Faker's seed and
     * ignored clock. It can coincide with an issued number; no VAT registration,
     * reservation, non-issuance or uniqueness is promised.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return new static(Organisasjonsnummer::fake(seed: $seed, now: $now)->value().'MVA');
    }

    /** Remove the MVA suffix and retain the organisation control digit. */
    public function toOrganisasjonsnummer(): Organisasjonsnummer
    {
        return new Organisasjonsnummer(substr($this->value, 0, -3));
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
        $core = substr($this->value, 0, 9);

        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($core, 1, 7).'MVA',
            VatFormat::Separated => substr($core, 0, 3).' '.substr($core, 3, 3).' '.substr($core, 6, 3).' MVA',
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
