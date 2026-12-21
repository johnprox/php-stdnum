<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AU;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\AU\Internal\AbnChecksum;
use Stdnum\AU\Internal\AbnFaker;
use Stdnum\AU\Internal\NumberInput;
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
 * Australian Business Number: the ABR's eleven-digit modulus-89 identifier.
 *
 * Whitespace is stripped; digits, width and the complete issuer verification
 * equation are checked. Both congruent leading pairs are accepted where the
 * equation permits two. The nine-digit body need not satisfy the ACN control:
 * embedding applies only to relevant company registrations.
 *
 * Tax, Company and Person are maximal purposes, not proof of a value's holder
 * class [UNSOURCED:au-abn-holder-possibility]. There is no offline holder
 * discriminator, GST claim, allocation check or status check.
 *
 * Rules, sources, Faker subset and neighbours: docs/reference/au.md#au-abn-provenance.
 *
 * @link https://abr.business.gov.au/Help/AbnFormat Australian Business Register — Format of the ABN
 * @link https://abr.business.gov.au/FAQ/ABNLookup ABN Lookup — public data and separate GST/status fields
 * @link https://www.abr.gov.au/business-super-funds-charities/applying-abn/abn-entitlement/sole-trader ABR — individual entitlement
 * @link https://www.abr.gov.au/business-super-funds-charities/applying-abn/abn-entitlement/companies-and-other-entities ABR — company and entity entitlement
 * @link https://www.abr.gov.au/business-super-funds-charities/applying-other-registrations/applying-gst-payg-and-other-registrations ABR — ABN tax administration and separate registrations
 * @link https://www.asic.gov.au/for-business-and-companies/companies/register-a-company/australian-company-number-acn ASIC — ABN/ACN identity and holder purposes
 */
#[NumberType(
    iso: Iso::AU,
    kind: Kind::Tax,
    name: 'Australian Business Number',
    abbreviation: 'ABN',
    additionalKinds: [Kind::Company, Kind::Person],
    id: 'au.abn',
)]
final readonly class Abn implements Detectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidAbnException::inputTooLarge($value);
            }

            $normalized = NumberInput::compact($value);
            if (! ctype_digit($normalized)) {
                throw InvalidAbnException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 11) {
                throw InvalidAbnException::invalidLength($normalized);
            }

            if (! AbnChecksum::passes($normalized)) {
                throw InvalidAbnException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidAbnException $e) {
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
        } catch (InvalidAbnException) {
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
        } catch (InvalidAbnException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate the unique-leading-pair subset (body residue 11..88).
     * Structural only; outputs may be issued. No date is encoded: now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return new self(AbnFaker::build($seed));
    }

    /**
     * Construct the matching-suffix form under Corporations Act ss 153 and 601DE.
     * Two control pairs may pass. In that case the caller must supply the pair.
     */
    public static function fromRegistrationNumber(
        #[\SensitiveParameter] Acn|Arbn $registrationNumber,
        #[\SensitiveParameter] ?string $checkDigits = null,
    ): ?self {
        if ($checkDigits !== null && preg_match('/\A[0-9]{2}\z/D', $checkDigits) !== 1) {
            throw new InvalidArgumentException('An ABN control pair requires exactly two ASCII digits.');
        }

        $body = $registrationNumber->value();
        $checkDigits ??= AbnChecksum::uniquePair($body);

        return $checkDigits === null ? null : new self($checkDigits.$body);
    }

    /** Test the statutory nine-digit overlap alone. The holder and register remain unknown. */
    public function containsRegistrationNumber(#[\SensitiveParameter] Acn|Arbn $registrationNumber): bool
    {
        return str_ends_with($this->value, $registrationNumber->value());
    }

    /** Company route, Corporations Act s 153. No register or holder inference. */
    public function toMatchingAcn(): ?Acn
    {
        return Acn::tryParse(substr($this->value, 2));
    }

    /** Registered-body route, s 601DE. The same suffix may also pass ACN validation. */
    public function toMatchingArbn(): ?Arbn
    {
        return Arbn::tryParse(substr($this->value, 2));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(AbnFormat $format = AbnFormat::Raw): string
    {
        return match ($format) {
            AbnFormat::Raw => $this->value,
            AbnFormat::Masked => Mask::window($this->value, 1, 9),
            AbnFormat::Separated => substr($this->value, 0, 2).' '.substr($this->value, 2, 3).' '.substr($this->value, 5, 3).' '.substr($this->value, 8, 3),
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
