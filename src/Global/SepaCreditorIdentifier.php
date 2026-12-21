<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Iso7064Mod97_10;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\BE\Vat as BelgianVat;
use Stdnum\BG\Vat as BulgarianVat;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\DK\Vat as DanishVat;
use Stdnum\EE\Isikukood;
use Stdnum\EE\Registrikood;
use Stdnum\ES\Vat as SpanishVat;
use Stdnum\FI\Ytunnus;
use Stdnum\HR\Vat as CroatianVat;
use Stdnum\HU\Vat as HungarianVat;
use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\IT\PartitaIva\PartitaIva;
use Stdnum\Kind;
use Stdnum\LV\Vat as LatvianVat;
use Stdnum\MT\IdentityCard;
use Stdnum\NL\Kvk;
use Stdnum\NO\Organisasjonsnummer;
use Stdnum\PL\Vat as PolishVat;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\RO\Vat as RomanianVat;
use Stdnum\SE\Orgnr;
use Stdnum\SI\Vat as SlovenianVat;
use Stdnum\SM\Coe;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * EPC SDD creditor scheme identification (AT-E005).
 *
 * Supply ZZZ for the default business code. Where accepted, an alternative
 * code represents a creditor substitution under EPC262-08 §4. Check the
 * national arrangement separately. Extraction returns null for an issuer
 * mismatch, an unsupported route or a failed national check. Preserve the
 * business code separately to reproduce the original CI.
 *
 * @see https://www.europeanpaymentscouncil.eu/document-library/guidance-documents/creditor-identifier-overview
 */
#[GlobalNumberType(kind: Kind::Bank, name: 'SEPA Direct Debit Creditor Identifier', abbreviation: 'SEPA CI', id: 'global.sepa_creditor_identifier')]
final readonly class SepaCreditorIdentifier implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** EPC409-09 v8 jurisdictions including their separately coded territories. */
    private const array COUNTRIES = [
        'AD', 'AL', 'AT', 'AX', 'BE', 'BG', 'BL', 'CH', 'CY', 'CZ', 'DE', 'DK', 'EE', 'ES', 'FI',
        'FR', 'GB', 'GF', 'GG', 'GI', 'GP', 'GR', 'HR', 'HU', 'IE', 'IM', 'IS', 'IT', 'JE', 'LI',
        'LT', 'LU', 'LV', 'MC', 'MD', 'ME', 'MF', 'MK', 'MQ', 'MT', 'NL', 'NO', 'PL', 'PM', 'PT',
        'RE', 'RO', 'RS', 'SE', 'SI', 'SK', 'SM', 'VA', 'YT',
    ];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidSepaCreditorIdentifierException::inputTooLarge($value);
        }
        $compact = strtoupper(str_replace(' ', '', $value));
        if (preg_match("~\\A[A-Z]{2}[0-9]{2}[A-Z0-9/?:().,'+\\-]*\\z~D", $compact) !== 1
            || str_contains($compact, '//') || str_ends_with($compact, '/')) {
            throw InvalidSepaCreditorIdentifierException::invalidFormat($value);
        }
        if (strlen($compact) < 8 || strlen($compact) > 35) {
            throw InvalidSepaCreditorIdentifierException::invalidLength($value);
        }
        $country = substr($compact, 0, 2);
        $business = substr($compact, 4, 3);
        $national = substr($compact, 7);
        if (! in_array($country, self::COUNTRIES, true)
            || ($country === 'DE' && ! ctype_alnum($business))
            || ! self::nationalFormat($country, $national)) {
            throw InvalidSepaCreditorIdentifierException::invalidComponent($value);
        }
        // Punctuation in the national identifier stays in canonical text.
        // Neither that punctuation nor the business code contributes to the check.
        $payload = preg_replace('/[^A-Z0-9]/', '', $national).$country;
        if (Iso7064Mod97_10::checkDigits($payload) !== substr($compact, 2, 2)) {
            throw InvalidSepaCreditorIdentifierException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($compact);
    }

    /** EPC262-08 §8. Other communities use just the scheme-level checks. */
    private static function nationalFormat(#[\SensitiveParameter] string $country, #[\SensitiveParameter] string $national): bool
    {
        $pattern = match ($country) {
            'AT' => '0[0-9]{10}',
            'BE' => '(?:[0-9]{10}|[0-9]{3}D[0-9]{1,9})',
            'CH', 'DE', 'HR', 'LI' => '[0-9]{11}',
            'CY' => '[A-Z0-9]{4}',
            'CZ' => '[1-9][0-9]{4}',
            'DK' => '[A-Z0-9]{4}[0-9]{8}',
            'EE' => '[A-Z]{2}[0-9]{11}',
            'ES' => '[A-Z0-9]{9}',
            'FR', 'MC' => '[A-Z0-9]{6}',
            'GB' => 'SDD[A-Z0-9]{4}[0-9]{6}[A-Z0-9]{0,15}',
            'GR' => '[0-9]{5}',
            'HU' => '[AE][0-9]{8}',
            'IE', 'PT' => '[0-9]{6}',
            'IT', 'SM' => '[A-Z0-9]{16}',
            'LT' => '[0-9P][0-9]{8}',
            'LU' => '0[A-Z0-9]{18}',
            'LV' => '[A-Z0-9]{11}',
            'MT' => '[0-9]{9}[A-Z]',
            'NL' => '[0-9]{12}',
            'NO' => '[0-9]{9}',
            'SE' => '[0-9]{10}',
            'SI' => '[0-9]{8}',
            'SK' => '7[0-9]{10}',
            default => null,
        };

        return $pattern === null || preg_match('/\A'.$pattern.'\z/D', $national) === 1;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidSepaCreditorIdentifierException) {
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
        } catch (InvalidSepaCreditorIdentifierException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        // Only the business code varies on the Bundesbank's designated test CI.
        $business = sprintf('%03d', Fake::rng($seed)->nextInt(0, 999));

        return new static('DE98'.$business.'09999999999');
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('SepaCreditorIdentifier has no canonical text.');
        }

        return $value;
    }

    public function countryCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function checkDigits(): string
    {
        return substr($this->value(), 2, 2);
    }

    /** EPC262-08 §§3–4. ZZZ means unused. The business code lies outside the creditor identity. */
    public function businessCode(): ?string
    {
        $code = substr($this->value(), 4, 3);

        return $code === 'ZZZ' ? null : $code;
    }

    /** National component in canonical spelling, including any punctuation. */
    public function nationalIdentifier(): string
    {
        return substr($this->value(), 7);
    }

    /** EPC262-08 §4. Only the business code may differ. */
    public function sameCreditorIdentifier(#[\SensitiveParameter] self $other): bool
    {
        return $this->countryCode() === $other->countryCode()
            && $this->nationalIdentifier() === $other->nationalIdentifier();
    }

    /** All supported construction routes supply an alphanumeric national field. */
    private static function compose(
        #[\SensitiveParameter] string $country,
        #[\SensitiveParameter] string $national,
        #[\SensitiveParameter] string $businessCode,
    ): self {
        if (preg_match("~\\A[A-Z0-9/?:().,'+\\-]{3}\\z~D", $businessCode) !== 1
            || str_contains($businessCode, '//')
            || ($country === 'MT' && ! ctype_alnum($businessCode))) {
            throw new InvalidArgumentException('Expected a three-character SEPA business code in canonical spelling.');
        }

        return new self($country.Iso7064Mod97_10::checkDigits($national.$country).$businessCode.$national);
    }

    /** EPC262-08 §8.1.2. The alternative PSP-assigned form has no enterprise number. */
    public static function fromBelgianEnterpriseNumber(#[\SensitiveParameter] BelgianVat $number, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('BE', $number->compact(), $businessCode);
    }

    /** Only the numeric enterprise route can yield a Belgian number. A PSP allocation returns null. */
    public function toBelgianEnterpriseNumber(): ?BelgianVat
    {
        return $this->countryCode() === 'BE' && ctype_digit($this->nationalIdentifier())
            ? BelgianVat::tryParse($this->nationalIdentifier()) : null;
    }

    /** EPC262-08 §8.1.3. Supply the eleven-digit OIB and use ZZZ for the issued spelling. */
    public static function fromCroatianOib(#[\SensitiveParameter] CroatianVat $oib, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('HR', $oib->compact(), $businessCode);
    }

    /** Validate the OIB separately from the SEPA check digits. */
    public function toCroatianOib(): ?CroatianVat
    {
        return $this->countryCode() === 'HR' ? CroatianVat::tryParse($this->nationalIdentifier()) : null;
    }

    /** EPC262-08 §8.1.5. The inner country identifies the issuer of the registry or personal code. */
    public static function fromEstonianRegistryCode(#[\SensitiveParameter] Registrikood $code, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('EE', 'EE000'.$code->compact(), $businessCode);
    }

    /** Require the inner Estonian issuer and remove exactly three padding zeros. */
    public function toEstonianRegistryCode(): ?Registrikood
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'EE' && str_starts_with($national, 'EE000')
            ? Registrikood::tryParse(substr($national, 5)) : null;
    }

    /** Use the Estonian personal code in full after the inner EE issuer. */
    public static function fromEstonianPersonalCode(#[\SensitiveParameter] Isikukood $code, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('EE', 'EE'.$code->compact(), $businessCode);
    }

    /** Check the personal code at the reference date and require the inner EE issuer. */
    public function toEstonianPersonalCode(#[\SensitiveParameter] DateTimeImmutable $now): ?Isikukood
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'EE' && str_starts_with($national, 'EE')
            ? Isikukood::tryParse(substr($national, 2), $now) : null;
    }

    /** The Finnish CI omits the Business ID hyphen. */
    public static function fromFinnishBusinessId(#[\SensitiveParameter] Ytunnus $businessId, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('FI', $businessId->compact(), $businessCode);
    }

    /** Extract only the numeric Finnish Business ID layout. */
    public function toFinnishBusinessId(): ?Ytunnus
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'FI' && ctype_digit($national) ? Ytunnus::tryParse($national) : null;
    }

    /** Use the full sixteen-character personal fiscal code without padding. */
    public static function fromItalianCodiceFiscale(#[\SensitiveParameter] CodiceFiscale $code, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('IT', $code->compact(), $businessCode);
    }

    /** Revalidate the personal code at the supplied date. Padded VAT numbers return null. */
    public function toItalianCodiceFiscale(#[\SensitiveParameter] DateTimeImmutable $now): ?CodiceFiscale
    {
        return $this->countryCode() === 'IT' ? CodiceFiscale::tryParse($this->nationalIdentifier(), $now) : null;
    }

    /** EPC262-08 §8.1.11. The inverse would also admit temporary fiscal codes. */
    public static function fromItalianPartitaIva(#[\SensitiveParameter] PartitaIva $vat, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('IT', '00000'.$vat->compact(), $businessCode);
    }

    /** Only for the SEDA fee service. No implicit branch on a BIC8. */
    public static function fromItalianSedaBic(#[\SensitiveParameter] Bic $bic): ?self
    {
        return $bic->branchIdentifier() === null ? null : self::compose('IT', '00000'.$bic->compact(), 'SED');
    }

    /** Require the SED designation and exactly five padding zeros before the BIC11. */
    public function toItalianSedaBic(): ?Bic
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'IT' && $this->businessCode() === 'SED' && str_starts_with($national, '00000')
            ? Bic::tryParse(substr($national, 5)) : null;
    }

    /** Only Latvia's Enterprise Register series qualify for EPC262-08 §8.1.12. */
    public static function fromLatvianEnterpriseNumber(#[\SensitiveParameter] LatvianVat $number, #[\SensitiveParameter] string $businessCode): ?self
    {
        $national = $number->compact();

        return preg_match('/\A[45][0-9]{10}\z/D', $national) === 1 ? self::compose('LV', $national, $businessCode) : null;
    }

    /** Extract only the eleven-digit Latvian enterprise series beginning with 4 or 5. */
    public function toLatvianEnterpriseNumber(): ?LatvianVat
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'LV' && preg_match('/\A[45][0-9]{10}\z/D', $national) === 1
            ? LatvianVat::tryParse($national) : null;
    }

    /** EPC262-08 §8.1.15 lists four identity card suffixes for the CI. */
    public static function fromMalteseIdentityCard(#[\SensitiveParameter] IdentityCard $card, #[\SensitiveParameter] string $businessCode): ?self
    {
        return str_contains('MGLH', $card->compact()[-1]) ? self::compose('MT', '00'.$card->compact(), $businessCode) : null;
    }

    /** Remove two leading zeros only for the M, G, L and H card series. */
    public function toMalteseIdentityCard(): ?IdentityCard
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'MT' && str_starts_with($national, '00') && str_contains('MGLH', $national[-1])
            ? IdentityCard::tryParse(substr($national, 2)) : null;
    }

    /** EPC262-08 §8.1.17. DummyKvK also fills all twelve positions, so no inverse. */
    public static function fromDutchKvk(
        #[\SensitiveParameter] Kvk $kvk,
        #[\SensitiveParameter] string $pspCode,
        #[\SensitiveParameter] string $businessCode,
    ): self {
        if (preg_match('/\A[0-9]{4}\z/D', $pspCode) !== 1) {
            throw new InvalidArgumentException('The Dutch PSP code requires four ASCII digits.');
        }

        return self::compose('NL', $kvk->compact().$pspCode, $businessCode);
    }

    /** Retain the SM prefix and pad the COE on the left with nine zeros. */
    public static function fromSanMarinoCoe(#[\SensitiveParameter] Coe $coe, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('SM', '000000000'.$coe->compact(), $businessCode);
    }

    /** Require nine zeros before SM. An individual ISS reference returns null. */
    public function toSanMarinoCoe(): ?Coe
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'SM' && str_starts_with($national, '000000000SM')
            ? Coe::tryParse(substr($national, 9)) : null;
    }

    /** EPC262-08 §8.1.21. Use the eight-digit tax number and ZZZ for the issued spelling. */
    public static function fromSlovenianTaxNumber(#[\SensitiveParameter] SlovenianVat $number, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('SI', $number->compact(), $businessCode);
    }

    /** Validate the Slovenian tax number independently of the SEPA check digits. */
    public function toSlovenianTaxNumber(): ?SlovenianVat
    {
        return $this->countryCode() === 'SI' ? SlovenianVat::tryParse($this->nationalIdentifier()) : null;
    }

    /** Place the complete nine-character fiscal code, including its control, in the national field. */
    public static function fromSpanishNif(#[\SensitiveParameter] SpanishVat $nif, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('ES', $nif->compact(), $businessCode);
    }

    /** Check the fiscal code against supported Spanish NIF profiles, including NIE. */
    public function toSpanishNif(): ?SpanishVat
    {
        return $this->countryCode() === 'ES' ? SpanishVat::tryParse($this->nationalIdentifier()) : null;
    }

    /** EPC262-08 §8.2.1. Use ZZZ for issuance. Return null unless the EIK has nine digits (type 1). */
    public static function fromBulgarianEik(#[\SensitiveParameter] BulgarianVat $eik, #[\SensitiveParameter] string $businessCode): ?self
    {
        $national = $eik->compact();

        return strlen($national) === 9 ? self::compose('BG', '1'.$national, $businessCode) : null;
    }

    /** Type 1 with a nine-digit EIK only. PSP-generated codes return null. */
    public function toBulgarianEik(): ?BulgarianVat
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'BG' && preg_match('/\A1[0-9]{9}\z/D', $national) === 1
            ? BulgarianVat::tryParse(substr($national, 1)) : null;
    }

    /** The caller must establish that the Danish number is a CVR. */
    public static function fromDanishCvr(
        #[\SensitiveParameter] DanishVat $cvr,
        #[\SensitiveParameter] string $pspRegistration,
        #[\SensitiveParameter] string $businessCode,
    ): self {
        if (preg_match('/\A[A-Z0-9]{4}\z/D', $pspRegistration) !== 1) {
            throw new InvalidArgumentException('The Danish PSP registration requires four uppercase ASCII letters or digits.');
        }

        return self::compose('DK', $pspRegistration.$cvr->compact(), $businessCode);
    }

    /** Discard the four PSP characters. The caller must confirm that the remaining number is a CVR. */
    public function toDanishCvr(): ?DanishVat
    {
        return $this->countryCode() === 'DK' ? DanishVat::tryParse(substr($this->nationalIdentifier(), 4)) : null;
    }

    /** EPC262-08 §8.2.4. The alternative E series carries another identifier. */
    public static function fromHungarianTaxNumber(#[\SensitiveParameter] HungarianVat $number, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('HU', 'A'.$number->compact(), $businessCode);
    }

    /** Extract the tax number from the A series. Keep any business code separately. */
    public function toHungarianTaxNumber(): ?HungarianVat
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'HU' && str_starts_with($national, 'A')
            ? HungarianVat::tryParse(substr($national, 1)) : null;
    }

    /** The Norwegian profile describes the code as unused. This factory always writes ZZZ. */
    public static function fromNorwegianOrganisationNumber(#[\SensitiveParameter] Organisasjonsnummer $number): self
    {
        return self::compose('NO', $number->compact(), 'ZZZ');
    }

    /** Validate the nine-digit Norwegian number independently of the imported business code. */
    public function toNorwegianOrganisationNumber(): ?Organisasjonsnummer
    {
        return $this->countryCode() === 'NO' ? Organisasjonsnummer::tryParse($this->nationalIdentifier()) : null;
    }

    /** EPC262-08 §8.2.8. Resident NIP and ZZZ for issuance. NIW prevents a unique inverse. */
    public static function fromPolishNip(#[\SensitiveParameter] PolishVat $nip, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('PL', $nip->compact(), $businessCode);
    }

    /** Romanian individual route. The factory supplies ZZZ for the unused business code. */
    public static function fromRomanianCnp(#[\SensitiveParameter] Cnp $cnp): self
    {
        return self::compose('RO', $cnp->compact(), 'ZZZ');
    }

    /** Check the thirteen-digit personal number at the reference date. A CUI returns null. */
    public function toRomanianCnp(#[\SensitiveParameter] DateTimeImmutable $now): ?Cnp
    {
        return $this->countryCode() === 'RO' ? Cnp::tryParse($this->nationalIdentifier(), $now) : null;
    }

    /** Romanian legal entity route. The factory combines the bare fiscal code with ZZZ. */
    public static function fromRomanianCui(#[\SensitiveParameter] RomanianVat $cui): self
    {
        return self::compose('RO', $cui->compact(), 'ZZZ');
    }

    /** Require a numeric fiscal code without a country prefix. A CNP returns null. */
    public function toRomanianCui(): ?RomanianVat
    {
        $national = $this->nationalIdentifier();

        return $this->countryCode() === 'RO' && ctype_digit($national) ? RomanianVat::tryParse($national) : null;
    }

    /** Use the ten-digit organisation number without a hyphen or a century prefix. */
    public static function fromSwedishOrganisationNumber(#[\SensitiveParameter] Orgnr $number, #[\SensitiveParameter] string $businessCode): self
    {
        return self::compose('SE', $number->compact(), $businessCode);
    }

    /** Validate the Swedish organisation number separately from the CI check digits. */
    public function toSwedishOrganisationNumber(): ?Orgnr
    {
        return $this->countryCode() === 'SE' ? Orgnr::tryParse($this->nationalIdentifier()) : null;
    }

    /** EPC262-08 §8.2.12. Only the issuing PSP's first four BIC characters survive. */
    public static function fromUkBic(
        #[\SensitiveParameter] Bic $bic,
        #[\SensitiveParameter] string $serviceUserNumber,
        #[\SensitiveParameter] string $extension,
        #[\SensitiveParameter] string $businessCode,
    ): self {
        if (preg_match('/\A[0-9]{6}\z/D', $serviceUserNumber) !== 1
            || preg_match('/\A[A-Z0-9]{0,15}\z/D', $extension) !== 1) {
            throw new InvalidArgumentException('Expected a six-digit Bacs SUN field and up to fifteen uppercase ASCII letters or digits.');
        }

        return self::compose('GB', 'SDD'.substr($bic->compact(), 0, 4).$serviceUserNumber.$extension, $businessCode);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] SepaCreditorIdentifierFormat $format = SepaCreditorIdentifierFormat::Raw): string
    {
        return match ($format) {
            SepaCreditorIdentifierFormat::Raw => $this->value(),
            SepaCreditorIdentifierFormat::Masked => Mask::window($this->value()),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->format();
    }

    public function __toString(): string
    {
        return $this->format();
    }

    /** @return array<never, never> */
    public function __debugInfo(): array
    {
        return [];
    }
}
