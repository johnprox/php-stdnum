<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FI;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\FI\Internal\YtunnusChecksum;
use Stdnum\FI\Internal\YtunnusFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Finnish Business ID: seven body digits and one MOD11 control, retaining zeros.
 * Local structure only; no business existence, status or VAT registration claim.
 * Sources, rules and limitations: docs/reference/fi.md#fi-ytunnus-provenance.
 * [UNSOURCED:fi-ytunnus-allocation-unchecked] Allocation is not checked.
 *
 * @link https://www.finlex.fi/fi/lainsaadanto/2001/288 Section3, Business ID control
 * @link https://www.prh.fi/en/companiesandorganisations/yhdistysrekisteri/business_id.html PRH format and illustration
 * @link https://www.vero.fi/globalassets/tietoa-verohallinnosta/ohjelmistokehittajille/finnish-tax-administration_the-control-character-for-verifying-the-authenticity-of-finnish-business-ids-and-personal-identity-codes.pdf Vero v2.0, 1January2023, section1.1
 */
#[NumberType(iso: Iso::FI, kind: Kind::Company, name: 'Finnish Business ID', localName: 'Y-tunnus', abbreviation: 'Y-tunnus', id: 'fi.ytunnus')]
final readonly class Ytunnus implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidYtunnusException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                if (preg_match('/\A[0-9]{7}-[0-9]\z/D', $normalized) !== 1) {
                    throw InvalidYtunnusException::invalidFormat($normalized);
                }
                $normalized = str_replace('-', '', $normalized);
            }
            if (strlen($normalized) !== 8) {
                throw InvalidYtunnusException::invalidLength($normalized);
            }
            if (YtunnusChecksum::digit(substr($normalized, 0, 7)) !== substr($normalized, 7)) {
                throw InvalidYtunnusException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidYtunnusException $exception) {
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
        } catch (InvalidYtunnusException) {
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
        } catch (InvalidYtunnusException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Synthetic structure/control only; the clock is ignored without inspection. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(YtunnusFaker::build(Fake::rng($seed)));
    }

    public function getBody(): string
    {
        return substr($this->value, 0, 7);
    }

    public function getCheckDigit(): string
    {
        return substr($this->value, 7);
    }

    /** Structural VAT representation only. Registration is independent. */
    public function toVat(): Vat
    {
        return new Vat($this->value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] YtunnusFormat $format = YtunnusFormat::Raw): string
    {
        return match ($format) {
            YtunnusFormat::Raw => $this->value,
            YtunnusFormat::Masked => Mask::window($this->value),
            YtunnusFormat::Separated => $this->getBody().'-'.$this->getCheckDigit(),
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
