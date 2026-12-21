<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Internal\ImeiFaker;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Checked display IMEI: TAC8, SNR6 and a Luhn digit; never the network spare.
 * [UNSOURCED:global-imei-allocation-unchecked] TAC/SNR assignment is unchecked.
 * Sources, rules and limitations: docs/reference/international.md#global-imei-provenance.
 *
 * @link https://www.etsi.org/deliver/etsi_ts/123000_123099/123003/19.08.00_60/ts_123003v190800p.pdf Clauses 6.2–6.4 and normative Annex B
 * @link https://imeidb.gsma.com/imei/resources/documents/TS.06%20v28.1%20IMEI%20Allocation%20and%20Approval%20Process.pdf Allocation and historical TAC/FAC context
 * @link https://www.rfc-editor.org/rfc/rfc7254.html Separate URN representation and privacy
 */
#[GlobalNumberType(kind: Kind::Object, name: 'International Mobile station Equipment Identity', abbreviation: 'IMEI', id: 'global.imei')]
final readonly class Imei implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidImeiException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidImeiException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 15) {
                throw InvalidImeiException::invalidLength($normalized);
            }
            if (! Luhn::isValid($normalized)) {
                throw InvalidImeiException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidImeiException $exception) {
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
        } catch (InvalidImeiException) {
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
        } catch (InvalidImeiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Display control only, never allocation or device authenticity. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Fourteen decimal draws and a display control; no allocation, clock read or lookup. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(ImeiFaker::build(Fake::rng($seed)));
    }

    /** Shared decimal RR 99 multimode identity only (TIA MEID FAQ, question 26). */
    public function toMeid(): ?Meid
    {
        return str_starts_with($this->value, '99') ? new Meid($this->value) : null;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    /** The first eight positions; historical TAC/FAC partitions are not inferred. */
    public function getTypeAllocationCode(): string
    {
        return substr($this->value, 0, 8);
    }

    public function getSerialNumber(): string
    {
        return substr($this->value, 8, 6);
    }

    public function getCheckDigit(): string
    {
        return $this->value[14];
    }

    /** Caller-supplied SVN, including reserved 99; no software or assignment lookup. */
    public function toImeisv(#[\SensitiveParameter] string $softwareVersionNumber): Imeisv
    {
        if (preg_match('/\A[0-9]{2}\z/D', $softwareVersionNumber) !== 1) {
            throw new InvalidArgumentException('IMEISV software version requires exactly two ASCII decimal digits.');
        }

        return new Imeisv(substr($this->value, 0, 14).$softwareVersionNumber);
    }

    public function format(#[\SensitiveParameter] ImeiFormat $format = ImeiFormat::Raw): string
    {
        return match ($format) {
            ImeiFormat::Raw => $this->value,
            ImeiFormat::Masked => Mask::window($this->value),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    /** @return array<never, never> */
    public function __debugInfo(): array
    {
        return [];
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
