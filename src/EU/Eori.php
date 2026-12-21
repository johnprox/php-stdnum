<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\EE\Isikukood;
use Stdnum\EE\Registrikood;
use Stdnum\FI\Vat as FinnishVat;
use Stdnum\FI\Ytunnus;
use Stdnum\FI\YtunnusFormat;
use Stdnum\FR\Siren;
use Stdnum\FR\Siret;
use Stdnum\GB\Vat as GbVat;
use Stdnum\Iso;
use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\IT\CodiceFiscale\Internal\CheckChar;
use Stdnum\Kind;
use Stdnum\LV\PersonasKods;
use Stdnum\NL\Rsin;
use Stdnum\PL\Regon;
use Stdnum\PL\Vat as Nip;
use Stdnum\Region;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\SE\Orgnr;
use Stdnum\SE\Personnummer;
use Stdnum\SI\Vat as SlovenianTaxNumber;
use Stdnum\SK\Ico;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * EORI envelope for EU issuers and the separate GB/XI representations.
 * National bodies use a case-preserved ASCII graphic transport envelope; no checksum,
 * holder class, registration or customs eligibility is inferred.
 * [UNSOURCED:eu-eori-national-formation-unchecked] national issuance is not validated.
 * [CORROBORATED:eu-eori-character-envelope] EORI/TCUIN field syntax, not national formation.
 * [CORROBORATED:eu-eori-uk-width-interval] retain 12..15 against conflicting guidance.
 * Explicit factories select particular national assignments. Callers must establish
 * the assignment route independently. See docs/guide/eori.md for each source and limit.
 * Sources, rules and limitations: docs/reference/eu.md#eu-eori-provenance.
 *
 * @link https://eur-lex.europa.eu/eli/reg_impl/2015/2447/2026-07-01/eng Annex 12-01, Title II, data element 1
 * @link https://www.gov.uk/guidance/economic-operators-registration-and-identification-eori/introduction
 * @link https://www.tax.service.gov.uk/check-eori-number GB 12 or 15 digits
 * @link https://www.gov.uk/government/publications/import-and-export-end-use-bill-of-discharge-bod4 12 to 15 digits
 * @link https://legislatie.just.ro/Public/DetaliiDocument/273915 Article 12
 * @link https://www.revenue.ie/en/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf Version 3.09, 21 October 2026, R0928
 */
#[NumberType(iso: Iso::EU, kind: Kind::Customs, name: 'Economic Operators Registration and Identification number', abbreviation: 'EORI', id: 'eu.eori')]
final readonly class Eori implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Domestic profiles with identical canonical customs and tax text. */
    private const array SHARED_TAX_PREFIXES = ['BE', 'DK', 'ES', 'HR', 'LU', 'LV', 'MT', 'PT', 'RO'];

    /** Maltese private declarant placeholder in a field with EORI Ref deselected. */
    private const string MALTA_PRIVATE_DECLARANT = 'MT90000010';

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidEoriException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[A-Za-z]{2}[\x21-\x7E]*\z/D', $normalized) !== 1) {
                throw InvalidEoriException::invalidFormat($normalized);
            }
            $prefix = strtoupper(substr($normalized, 0, 2));
            $body = substr($normalized, 2);
            if (strlen($body) < 1 || strlen($body) > 15) {
                throw InvalidEoriException::invalidLength($normalized);
            }
            $country = Iso::tryFrom($prefix);
            if ($prefix !== 'GB' && $prefix !== 'XI' && ($country === null || ! in_array($country, Region::EU->members(), true))) {
                throw InvalidEoriException::invalidComponent($normalized);
            }
            if ($prefix === 'GB' || $prefix === 'XI') {
                if (preg_match('/\A[0-9]+\z/D', $body) !== 1) {
                    throw InvalidEoriException::invalidFormat($normalized);
                }
                if (strlen($body) < 12) {
                    throw InvalidEoriException::invalidLength($normalized);
                }
            }
            $this->value = $prefix.$body;
        } catch (InvalidEoriException $exception) {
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
        } catch (InvalidEoriException) {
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
        } catch (InvalidEoriException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Envelope syntax does not supply independent evidence. */
    public static function corroboration(): array
    {
        return [];
    }

    /** Ordinary GB/XI 12-digit lexical subset only; no assignment or VAT claim. */
    public static function fake(
        #[\SensitiveParameter] ?string $prefix = null,
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $prefix = strtoupper($prefix ?? 'GB');
        if ($prefix !== 'GB' && $prefix !== 'XI') {
            throw new InvalidArgumentException('EORI Faker requires a qualified GB or XI prefix.');
        }
        $rng = Fake::rng($seed);
        $value = $prefix;
        for ($i = 0; $i < 12; $i++) {
            $value .= (string) $rng->nextInt(0, 9);
        }

        return new static($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function jurisdictionCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function nationalIdentifier(): string
    {
        return substr($this->value(), 2);
    }

    /**
     * Construct the documented domestic tax-based assignment. CZ, IE, IT and SK
     * have other assignment routes and are intentionally one-way here.
     * Belgian callers must establish an individual enterprise number first.
     * The prefix alone cannot establish that a VAT number is global.
     */
    public static function fromEuVat(#[\SensitiveParameter] Vat $vat): ?self
    {
        $national = $vat->toNational();
        if ($national instanceof FinnishVat) {
            return self::fromYtunnus($national->toYtunnus());
        }

        return match ($vat->country) {
            Iso::GR => new self('GR'.$national->value()),
            Iso::CZ, Iso::IT, Iso::SK => new self($vat->value()),
            Iso::IE => ctype_alnum($national->value()) ? new self($vat->value()) : null,
            default => self::sharesTaxText($vat->value()) ? new self($vat->value()) : null,
        };
    }

    /**
     * Project a tax spelling on a known domestic route. The date governs
     * Latvian validation. Never normalise case, punctuation or width here.
     * Belgian global VAT references are outside the enterprise assignment.
     * Neither conversion verifies that distinction.
     */
    public function toEuVatCandidate(#[\SensitiveParameter] DateTimeImmutable $now): ?Vat
    {
        $prefix = $this->jurisdictionCode();
        if ($prefix === 'FI') {
            $businessId = $this->toYtunnus();

            return $businessId === null ? null : Vat::fromNational($businessId->toVat());
        }
        $candidate = match ($prefix) {
            'GR' => 'EL'.$this->nationalIdentifier(),
            'PL' => preg_match('/\APL[0-9]{15}\z/D', $this->value) === 1 ? substr($this->value, 0, 12) : null,
            'SI' => preg_match('/\ASI[0-9]{8}O?\z/D', $this->value) === 1 ? substr($this->value, 0, 10) : null,
            default => self::sharesTaxText($this->value) ? $this->value : null,
        };
        if ($candidate === null) {
            return null;
        }
        $vat = Vat::tryParse($candidate, $now);

        return $vat?->value() === $candidate ? $vat : null;
    }

    private static function sharesTaxText(#[\SensitiveParameter] string $text): bool
    {
        if (str_starts_with($text, 'CY')) {
            // Cyprus Customs, 2021, slides 4–5 and 9–10. No extrapolation to new TFA numbers.
            return preg_match('/\ACY(?:00|1|90)/D', $text) === 1;
        }

        return $text !== self::MALTA_PRIVATE_DECLARANT && in_array(substr($text, 0, 2), self::SHARED_TAX_PREFIXES, true);
    }

    /**
     * Supply matching domestic registrations. The Ministry of Finance FAQ supports
     * the entity spelling. The local-unit suffix relies on secondary guidance
     * (PARP/EEN, 26 October 2022, slide 9, item 3). Confirm that route separately.
     */
    public static function fromPolishRegistration(
        #[\SensitiveParameter] Nip $nip,
        #[\SensitiveParameter] Regon $regon,
    ): self {
        $suffix = $regon->getLocalUnit() === null ? '00000' : substr($regon->value(), -5);

        return new self('PL'.$nip->value().$suffix);
    }

    /**
     * On the PARP/EEN local-unit route, supply the known nine-digit parent.
     * A zero suffix or a failed check returns null. Different parents can
     * produce valid candidates with the same suffix.
     */
    public function toLocalRegonCandidate(#[\SensitiveParameter] Regon $parent): ?Regon
    {
        if ($parent->getLocalUnit() !== null || preg_match('/\APL[0-9]{15}\z/D', $this->value) !== 1) {
            return null;
        }
        $suffix = substr($this->value, -5);
        if ($suffix === '00000' || ! Nip::isValid(substr($this->value, 2, 10))) {
            return null;
        }

        return Regon::tryParse($parent->value().$suffix);
    }

    /** Append the letter O only for the separate Slovenian individual assignment. */
    public static function fromSlovenianTaxNumber(
        #[\SensitiveParameter] SlovenianTaxNumber $taxNumber,
        #[\SensitiveParameter] bool $individual,
    ): self {
        return new self('SI'.$taxNumber->value().($individual ? 'O' : ''));
    }

    /** Prefer the French legal entity assignment for customs applications. */
    public static function fromSiren(#[\SensitiveParameter] Siren $siren): self
    {
        return new self('FR'.$siren->value());
    }

    /** The entity assignment only. For an establishment use toSiret()?->toSiren(). */
    public function toSiren(): ?Siren
    {
        return preg_match('/\AFR[0-9]{9}\z/D', $this->value) === 1 ? Siren::tryParse($this->nationalIdentifier()) : null;
    }

    /** Reconstruct a legacy French establishment spelling. This cannot establish current usability. */
    public static function fromSiret(#[\SensitiveParameter] Siret $siret): self
    {
        return new self('FR'.$siret->value());
    }

    /** Recover the SIRET from a historical establishment record, or null for other or invalid bodies. */
    public function toSiret(): ?Siret
    {
        return preg_match('/\AFR[0-9]{14}\z/D', $this->value) === 1 ? Siret::tryParse($this->nationalIdentifier()) : null;
    }

    /** The Finnish customs spelling retains the Business ID hyphen. */
    public static function fromYtunnus(#[\SensitiveParameter] Ytunnus $businessId): self
    {
        return new self('FI'.$businessId->format(YtunnusFormat::Separated));
    }

    /** Require the hyphen and a valid control digit. A VAT-style body returns null. */
    public function toYtunnus(): ?Ytunnus
    {
        return preg_match('/\AFI[0-9]{7}-[0-9]\z/D', $this->value) === 1 ? Ytunnus::tryParse($this->nationalIdentifier()) : null;
    }

    /** Romanian domestic individual assignment under article 12(1)(b). */
    public static function fromCnp(#[\SensitiveParameter] Cnp $cnp): self
    {
        return new self('RO'.$cnp->value());
    }

    /** Read a domestic assignment only if the CNP validates on the supplied day. */
    public function toCnp(#[\SensitiveParameter] DateTimeImmutable $now): ?Cnp
    {
        return preg_match('/\ARO[0-9]{13}\z/D', $this->value) === 1 ? Cnp::tryParse($this->nationalIdentifier(), $now) : null;
    }

    /**
     * Article 12 requires the final national serial without an issuing-country prefix.
     * Return null for an unsupported country or a reference longer than 13 characters.
     *
     * @throws InvalidArgumentException for malformed references.
     */
    public static function fromRomanianForeignReference(
        #[\SensitiveParameter] Iso $establishment,
        #[\SensitiveParameter] string $reference,
    ): ?self {
        if (! self::supportsForeignReference($establishment, $reference) || strlen($reference) > 13) {
            return null;
        }

        return new self('RO'.$establishment->value.$reference);
    }

    /**
     * Latvian sections 20.3–4 retain only the last thirteen characters of the reference.
     * Return null for an unsupported country.
     *
     * @throws InvalidArgumentException for malformed references.
     */
    public static function fromLatvianForeignReference(
        #[\SensitiveParameter] Iso $country,
        #[\SensitiveParameter] string $reference,
    ): ?self {
        return self::supportsForeignReference($country, $reference) ? new self('LV'.$country->value.substr($reference, -13)) : null;
    }

    private static function supportsForeignReference(
        #[\SensitiveParameter] Iso $country,
        #[\SensitiveParameter] string $reference,
    ): bool {
        if (InputBound::exceeds($reference) || preg_match('/\A[A-Za-z0-9]+\z/D', $reference) !== 1) {
            throw new InvalidArgumentException('Supply the national reference in ASCII letters and digits.');
        }

        return $country !== Iso::XK && ! Region::EU->includes($country);
    }

    /** Estonian operator with a commercial register code. */
    public static function fromRegistrikood(#[\SensitiveParameter] Registrikood $registration): self
    {
        return new self('EE'.$registration->value());
    }

    /** Use only for an Estonian operator assigned a personal code for customs. */
    public static function fromIsikukood(#[\SensitiveParameter] Isikukood $personalCode): self
    {
        return new self('EE'.$personalCode->value());
    }

    /** Latvian domestic individual assignment under section 20.1. */
    public static function fromPersonasKods(#[\SensitiveParameter] PersonasKods $personalCode): self
    {
        return new self('LV'.$personalCode->value());
    }

    /** Use the RSIN route for an eligible Dutch entity filing its own declaration. */
    public static function fromRsin(#[\SensitiveParameter] Rsin $rsin): self
    {
        return new self('NL'.$rsin->value());
    }

    /**
     * Domestic Swedish companies only. Conservatively return null for 5164
     * (includes branches) and 444 or 502 (possible foreign assignments).
     * Domestic banks and insurers also use 502. Parse a known EORI directly.
     */
    public static function fromOrgnr(#[\SensitiveParameter] Orgnr $organisation): ?self
    {
        $number = $organisation->value();
        if (str_starts_with($number, '5164') || str_starts_with($number, '444') || str_starts_with($number, '502')) {
            return null;
        }

        return new self('SE'.$number);
    }

    /** Swedish sole traders. Customs text loses the century. */
    public static function fromPersonnummer(#[\SensitiveParameter] Personnummer $personalNumber): self
    {
        return new self('SE'.substr($personalNumber->value(), -10));
    }

    /** Italian natural-person route. The sixteenth character is computed on return. */
    public static function fromCodiceFiscale(#[\SensitiveParameter] CodiceFiscale $code): self
    {
        return new self('IT'.substr($code->value(), 0, 15));
    }

    /** Restore the Italian control character and return null if the code fails validation on the supplied day. */
    public function toCodiceFiscale(#[\SensitiveParameter] DateTimeImmutable $now): ?CodiceFiscale
    {
        if (preg_match('/\AIT[A-Z0-9]{15}\z/D', $this->value) !== 1) {
            return null;
        }
        $body = $this->nationalIdentifier();

        return CodiceFiscale::tryParse($body.CheckChar::compute($body), $now);
    }

    /**
     * Non-business legal persons without DIČ. A twelve-digit unit IČO returns null.
     *
     * @throws InvalidArgumentException for any marker except 0I (zero and capital I).
     */
    public static function fromSlovakIco(#[\SensitiveParameter] Ico $ico, #[\SensitiveParameter] string $marker): ?self
    {
        if ($marker !== '0I') {
            throw new InvalidArgumentException('Expected the Slovak EORI marker 0I (zero and capital I).');
        }

        return strlen($ico->value()) === 8 ? new self('SK'.$marker.$ico->value()) : null;
    }

    /** Recover only the eight-digit IČO following the literal SK0I marker. */
    public function toSlovakIco(): ?Ico
    {
        return preg_match('/\ASK0I[0-9]{8}\z/D', $this->value) === 1 ? Ico::tryParse(substr($this->value, 4)) : null;
    }

    /** UK VAT-registered route. The customs suffix must be supplied separately. */
    public static function fromGbVat(#[\SensitiveParameter] GbVat $vat, #[\SensitiveParameter] string $suffix): ?self
    {
        if (preg_match('/\A[0-9]{3}\z/D', $suffix) !== 1) {
            throw new InvalidArgumentException('Expected three ASCII digits for the customs suffix.');
        }
        $number = $vat->numericCore();

        return $number !== null && $vat->suffix() === null ? new self('GB'.$number.$suffix) : null;
    }

    /** Ordinary twelve-digit profile only. XI eligibility requires separate confirmation. */
    public function withUkPrefix(#[\SensitiveParameter] string $prefix): ?self
    {
        if ($prefix !== 'GB' && $prefix !== 'XI') {
            throw new InvalidArgumentException('Expected the UK customs prefix GB or XI.');
        }

        return preg_match('/\A(?:GB|XI)[0-9]{12}\z/D', $this->value) === 1 ? new self($prefix.$this->nationalIdentifier()) : null;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] EoriFormat $format = EoriFormat::Raw): string
    {
        return match ($format) {
            EoriFormat::Raw => $this->value,
            EoriFormat::Masked => trim(substr($this->value, 2), '*') === ''
                ? Mask::window($this->value)
                : Mask::window($this->value, 2),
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
