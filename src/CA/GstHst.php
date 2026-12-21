<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CA;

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
 * Format-only Canadian GST/HST CRA program account: BN9 + RT + reference4.
 * Accepts the complete compact or exactly single-space BN RT reference layout,
 * intact ASCII RT case folding and bounded outer SP/HT/LF/CR/VT/FF only.
 * All thirteen numeric positions, including leading zeros, remain strings.
 *
 * This confirms format and the supplied RT program context, not BN control,
 * CRA assignment, existence, current registration, holder identity, legal form
 * or entitlement to charge tax. RT0001 and RT9999 do not select a registration
 * regime or certify status; historical simplified accounts retain their identity.
 * [UNSOURCED:ca-gst-hst-formation] Every BN9/reference4 lexical combination is
 * accepted, including all zeros, without guessed checksum/allocation exclusions.
 * Generation is LEXICAL_ONLY, with no issuer-control or registration claim.
 * No status API or existence-verification capability is provided.
 * Bare BN belongs to BusinessNumber; other CRA programs remain declared gaps.
 * Explicit type selection is preferred over detection.
 *
 * Rules, sources and limitations: docs/reference/ca.md#ca-gst-hst-provenance
 *
 * @link https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/business-registration/business-number-program-account/need-program-accounts.html CRA full account identity and RT presentation
 * @link https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/2-1/required-registration.html GST/HST account and registration context
 * @link https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/news115/news115-excise-gst-hst-news-no-115.html Simplified RT0001 to RT9999 transition
 */
#[NumberType(
    iso: Iso::CA,
    kind: Kind::Vat,
    name: 'Canadian GST/HST program account (format only)',
    localName: 'Compte de programme TPS/TVH',
    abbreviation: 'GST/HST',
    additionalKinds: [Kind::Tax],
    id: 'ca.gst_hst',
)]
final readonly class GstHst implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidGstHstException::inputTooLarge($value);
            }

            $normalized = trim($value, " \t\n\r\v\f");
            // Recognize a complete envelope before judging either numeric width.
            // The two spaces are a pair: partial grouping is never normalized.
            if (preg_match('/\A([0-9]+)(?:[rR][tT]| [rR][tT] )([0-9]+)\z/D', $normalized, $parts) !== 1) {
                throw InvalidGstHstException::invalidFormat($normalized);
            }
            if (strlen($parts[1]) !== 9 || strlen($parts[2]) !== 4) {
                throw InvalidGstHstException::invalidLength($normalized);
            }

            $this->value = $parts[1].'RT'.$parts[2];
        } catch (InvalidGstHstException $exception) {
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
        } catch (InvalidGstHstException) {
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
        } catch (InvalidGstHstException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /**
     * LEXICAL_ONLY: one BN Faker call plus fixed RT0001, forwarding seed/now.
     * RT0001 supplies a representation, not ordinary registration evidence.
     * Unknown controls, assignment, reservation, uniqueness and status are unverified.
     * now is ignored. See docs/guide/generation.md and Deterministic generation and time for exact limits.
     */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(BusinessNumber::fake(seed: $seed, now: $now)->compact().'RT0001');
    }

    /** The CRA account prefix, without the RT designation and four reference digits. */
    public function toBusinessNumber(): BusinessNumber
    {
        return new BusinessNumber(substr($this->value, 0, 9));
    }

    /** Final four digits within the GST/HST program, including any leading zeros. */
    public function referenceNumber(): string
    {
        return substr($this->value, -4);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] GstHstFormat $format = GstHstFormat::Raw): string
    {
        return match ($format) {
            GstHstFormat::Raw => $this->value,
            GstHstFormat::Masked => Mask::window(Mask::window($this->value, 1, 8), 11, 3),
            GstHstFormat::Separated => substr($this->value, 0, 9).' RT '.substr($this->value, 11, 4),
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
