<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GB;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GB\Internal\VatChecksum;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * National GB VAT structure: nine digits, a nine-digit core plus three suffix
 * digits, or the supported historical GD000–499 / HA500–999 series.
 * Canonical GB is a library choice; all zeros and suffix identity are preserved.
 * Numeric controls follow the official November2020 MOD97/MOD9755 equations.
 * Historical algorithm allocation exclusions are deliberately not global bans.
 * [UNSOURCED:gb-vat-historical-domains] Broader structural acceptance.
 *
 * Only outer ASCII SP/HT/LF/CR/VT/FF, an optional intact GB token and complete
 * numeric 3/4/2[/3] grouping are tolerated. GD/HA have no invented checksum.
 * XI is a separately unsupported cross-border context, never an alias for GB.
 * No issuance, existence, registration, holder or exhaustive historical claim.
 * Companies House numbers, UTR and AFRS certificates are separate identities.
 *
 * Rules, source periods and limitations: docs/reference/gb.md#gb-vat-provenance
 *
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf Official historical GB VAT construction, printed8–9
 * @link https://www.gov.uk/hmrc-internal-manuals/vat-registration-manual/vatreg03700 Current nine-digit VAT identity
 * @link https://www.gov.uk/hmrc-internal-manuals/enquiry-manual/em3058 Structure versus registration and holder identity
 * @link https://www.gov.uk/hmrc-internal-manuals/vat-registration-manual/vatreg12450 GD/HA manual record identity
 * @link https://www.gov.uk/guidance/vat-on-movements-of-goods-between-northern-ireland-and-the-eu Separate XI context
 */
#[NumberType(
    iso: Iso::GB,
    kind: Kind::Vat,
    name: 'United Kingdom VAT number (structure only)',
    abbreviation: 'VAT',
    id: 'gb.vat',
)]
final readonly class Vat implements SemanticExtractor, Detectable, BranchCorroborated, Fakeable, Formattable, JsonSerializable, Stringable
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
            if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                throw InvalidVatException::unsupportedIdentifierClass($normalized);
            }
            if (str_starts_with($normalized, 'GB')) {
                $normalized = ltrim(substr($normalized, 2), " \t\n\r\v\f");
            }

            if (preg_match('/\A(?:GD|HA)[0-9]*\z/D', $normalized) === 1) {
                if (strlen($normalized) !== 5) {
                    throw InvalidVatException::invalidLength($normalized);
                }
                if (preg_match('/\A(?:GD[0-4][0-9]{2}|HA[5-9][0-9]{2})\z/D', $normalized) !== 1) {
                    throw InvalidVatException::invalidComponent($normalized);
                }
            } else {
                if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                    if (preg_match('/\A[0-9]{3}[\x20\x09\x0A\x0D\x0B\x0C]+[0-9]{4}[\x20\x09\x0A\x0D\x0B\x0C]+[0-9]{2}(?:[\x20\x09\x0A\x0D\x0B\x0C]+[0-9]{3})?\z/D', $normalized) !== 1) {
                        throw InvalidVatException::invalidFormat($normalized);
                    }
                    $normalized = str_replace([" ", "\t", "\n", "\r", "\v", "\f"], '', $normalized);
                }
                if (strlen($normalized) !== 9 && strlen($normalized) !== 12) {
                    throw InvalidVatException::invalidLength($normalized);
                }
                $core = substr($normalized, 0, 9);
                if ($core === '000000000') {
                    throw InvalidVatException::invalidComponent($normalized);
                }
                if (! VatChecksum::isValid($core)) {
                    throw InvalidVatException::invalidChecksum($normalized);
                }
            }

            $this->value = 'GB'.$normalized;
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

    public function corroborations(): array
    {
        return ctype_digit($this->value[2]) ? [Corroboration::Checksum] : [];
    }

    /**
     * One bounded MOD97 body draw, outside the November2020 exclusions.
     * now is ignored. Values may be issued; no registration, non-issuance,
     * reservation, uniqueness or fictionality guarantee is made.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = (string) $rng->nextInt(2_000_000, 8_999_999);

        return new static('GB'.$body.VatChecksum::calculate($body));
    }

    /** Remove the branch suffix or return null outside numeric registrations. */
    public function toBaseVat(): ?self
    {
        $core = $this->numericCore();

        return $core === null ? null : new self('GB'.$core);
    }

    /** Supply 001 to 999 to replace the branch. Non-numeric registrations return null. */
    public function withBranchSuffix(#[\SensitiveParameter] string $suffix): ?self
    {
        if (preg_match('/\A(?!000)[0-9]{3}\z/', $suffix) !== 1) {
            throw new InvalidArgumentException('A branch suffix must be between 001 and 999.');
        }

        $core = $this->numericCore();

        return $core === null ? null : new self('GB'.$core.$suffix);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function series(): VatSeries
    {
        return match ($this->value[2]) {
            'G' => VatSeries::GovernmentDepartment,
            'H' => VatSeries::HealthAuthority,
            default => VatSeries::Numeric,
        };
    }

    /** Nine digits without the country prefix or optional suffix. */
    public function numericCore(): ?string
    {
        return $this->series() === VatSeries::Numeric ? substr($this->value, 2, 9) : null;
    }

    public function checkDigits(): ?string
    {
        return $this->series() === VatSeries::Numeric ? substr($this->value, 9, 2) : null;
    }

    /** The supplied three digits, including 000. Their presence does not establish a branch. */
    public function suffix(): ?string
    {
        return strlen($this->value) === 14 ? substr($this->value, 11) : null;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        $body = substr($this->value, 2);
        $numeric = ctype_digit($body[0]);

        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => $numeric ? 'GB'.Mask::window($body, 1, strlen($body) - 2) : 'GB'.substr($body, 0, 2).'***',
            VatFormat::Separated => $numeric
                ? 'GB '.substr($body, 0, 3).' '.substr($body, 3, 4).' '.substr($body, 7, 2).(strlen($body) === 12 ? ' '.substr($body, 9, 3) : '')
                : 'GB '.$body,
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
