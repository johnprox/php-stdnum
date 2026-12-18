<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GB;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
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
 * Companies House registration-number representation, checked structurally only.
 * Canonical text is eight ASCII characters: digits, two letters followed by six
 * alphanumeric characters, or historical R followed by seven digits. The broad
 * prefix/suffix branch includes NILLP and does not assert actual allocation.
 * [UNSOURCED:gb-company-number-structural-domain] Broader structural acceptance.
 *
 * Short numeric input is left-padded; prefixed input is never padded or converted.
 * ASCII case and outer SP/HT/LF/CR/VT/FF are tolerated. No checksum, existence,
 * status, legal-form, incorporation-eligibility or tax/VAT assertion is made.
 * Foreign home-register numbers and FCA-only references are separate identities;
 * a lexical collision cannot be distinguished without an external register.
 *
 * Rules, sources and limitations: docs/reference/gb.md#gb-company-number-provenance
 *
 * @link https://www.legislation.gov.uk/ukpga/2006/46/section/1066 Companies Act 2006, section 1066
 * @link https://find-and-update.company-information.service.gov.uk/company-lookup/search Companies House number field and numeric padding
 * @link https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com40011 HMRC CRN representation and foreign-register distinction
 * @link https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com100 HMRC historical CRN formats
 * @link https://ewf-legacy.companieshouse.gov.uk/help/en/stdwf/NILLP.html Companies House historical NILLP representation
 */
#[NumberType(
    iso: Iso::GB,
    kind: Kind::Company,
    name: 'Companies House registration number (structure only)',
    abbreviation: 'CRN',
    id: 'gb.company_number',
)]
final readonly class CompanyNumber implements Detectable, SemanticExtractor, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidCompanyNumberException::inputTooLarge($value);
            }

            $normalized = strtoupper(trim($value, " \t\n\r\v\f"));

            if ($normalized === '' || preg_match('/[^A-Z0-9]/', $normalized) === 1) {
                throw InvalidCompanyNumberException::invalidFormat($normalized);
            }
            if (preg_match('/\A[0-9]{1,8}\z/D', $normalized) === 1) {
                $normalized = str_pad($normalized, 8, '0', STR_PAD_LEFT);
            }
            if (strlen($normalized) !== 8) {
                throw InvalidCompanyNumberException::invalidLength($normalized);
            }
            if (preg_match('/\A(?:[0-9]{8}|[A-Z]{2}[A-Z0-9]{6}|R[0-9]{7})\z/D', $normalized) !== 1) {
                throw InvalidCompanyNumberException::invalidComponent($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidCompanyNumberException $e) {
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
        } catch (InvalidCompanyNumberException) {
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
        } catch (InvalidCompanyNumberException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /**
     * Eight-digit numeric structural subset 00000000–09999999; now is ignored.
     * Assignment, non-assignment, reservation, uniqueness and fictionality are
     * not guaranteed. No generated value is submitted to a register.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%08d', $rng->nextInt(0, 9_999_999)));
    }

    /** Supplied prefix spelling only, including the historical R, R0 and NILLP forms. */
    public function registerPrefix(): ?string
    {
        if (ctype_digit($this->value[0])) {
            return null;
        }
        if (ctype_digit($this->value[1])) {
            return $this->value[1] === '0' ? 'R0' : 'R';
        }

        return str_starts_with($this->value, 'NILLP') ? 'NILLP' : substr($this->value, 0, 2);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(CompanyNumberFormat $format = CompanyNumberFormat::Raw): string
    {
        return match ($format) {
            CompanyNumberFormat::Raw => $this->value,
            CompanyNumberFormat::Masked => Mask::window($this->value, 1, 6),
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
