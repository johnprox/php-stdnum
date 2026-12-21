<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\DE\Wkn;
use Stdnum\Global\Internal\IsinChecksum;
use Stdnum\Global\Internal\IsinFaker;
use Stdnum\Global\Internal\IsinPrefixes;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * International ISIN structure, qualified prefixes and expanded MOD10 control.
 * National NSIN controls, assignment, instrument existence and trading/status
 * are outside this contract. See docs/reference/banking-and-securities.md#global-isin-provenance.
 * [UNSOURCED:global-isin-prefix-policy] records finite prefix coverage and five former codes without inferring an
 * assignment period, exhaustive historical coverage or present allocation rights.
 *
 * @link https://www.iso.org/standard/78502.html ISO 6166:2021, edition 8
 * @link https://anna-web.org/additional-resources/ ANNA Guidelines v26, June 2026
 * @link https://www.wmdatenservice.com/de/wkn-isin/ German NNA formation
 */
#[GlobalNumberType(kind: Kind::Security, name: 'International Securities Identification Number', abbreviation: 'ISIN', id: 'global.isin')]
final readonly class Isin implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidIsinException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[A-Za-z0-9]+\z/D', $normalized) !== 1) {
                throw InvalidIsinException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 12) {
                throw InvalidIsinException::invalidLength($normalized);
            }
            $normalized = strtoupper($normalized);
            if (preg_match('/\A[A-Z]{2}[A-Z0-9]{9}[0-9]\z/D', $normalized) !== 1) {
                throw InvalidIsinException::invalidFormat($normalized);
            }
            if (! IsinPrefixes::accepts(substr($normalized, 0, 2))) {
                throw InvalidIsinException::invalidComponent($normalized);
            }
            if (! IsinChecksum::isValid($normalized)) {
                throw InvalidIsinException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidIsinException $exception) {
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
        } catch (InvalidIsinException) {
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
        } catch (InvalidIsinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> International control only, never domestic issuance or status. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** DE000 + numeric WKN-shaped body + international control; now ignored. */
    public static function fake(
        #[\SensitiveParameter] string $country = 'DE',
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(IsinFaker::build($country, $seed));
    }

    /**
     * Construct the WM DE000 profile only. A WKN also exists for some foreign
     * issues, whose actual ISIN cannot be derived by this calculation.
     */
    public static function fromWkn(#[\SensitiveParameter] Wkn $wkn): self
    {
        return self::fromBody('DE000'.$wkn->value());
    }

    /** Return the embedded WKN only for DE000 with a valid six-character body. */
    public function toWkn(): ?Wkn
    {
        return str_starts_with($this->value, 'DE000') ? Wkn::tryParse(substr($this->value, 5, 6)) : null;
    }

    /** The caller supplies the US or Canadian assignment context for a standard CUSIP. */
    public static function fromCusip(#[\SensitiveParameter] Cusip $cusip, #[\SensitiveParameter] Iso $country): ?self
    {
        if (! in_array($country, [Iso::US, Iso::CA], true) || ! ctype_alnum($cusip->value())) {
            return null;
        }

        return self::fromBody($country->value.$cusip->value());
    }

    /** Check the embedded domestic control for a US or Canadian NSIN only. */
    public function toCusip(): ?Cusip
    {
        return in_array($this->assignmentPrefix(), ['US', 'CA'], true) ? Cusip::tryParse($this->nsin()) : null;
    }

    /** Requires the underlying UK SEDOL, which can differ from a listing's SEDOL. */
    public static function fromUkSedol(#[\SensitiveParameter] Sedol $sedol): self
    {
        return self::fromBody('GB00'.$sedol->value());
    }

    /** Test the underlying code in a GB00 issue. A listing may use another SEDOL. */
    public function toUkSedolCandidate(): ?Sedol
    {
        return str_starts_with($this->value, 'GB00') ? Sedol::tryParse(substr($this->value, 4, 7)) : null;
    }

    private static function fromBody(#[\SensitiveParameter] string $body): self
    {
        return new self($body.IsinChecksum::checkDigit($body));
    }

    public function value(): string
    {
        return $this->value;
    }

    /** Assignment namespace, including non-national prefixes. */
    public function assignmentPrefix(): string
    {
        return substr($this->value(), 0, 2);
    }

    /** The national securities identifying number, including padding. */
    public function nsin(): string
    {
        return substr($this->value(), 2, 9);
    }

    public function checkDigit(): string
    {
        return $this->value()[11];
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] IsinFormat $format = IsinFormat::Raw): string
    {
        return match ($format) {
            IsinFormat::Raw => $this->value,
            IsinFormat::Masked => Mask::window($this->value, 1, 10),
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
