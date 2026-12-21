<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MX;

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
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Mexican RFC, using SAT's twelve/thirteen-character technical grammar.
 * Preserves Ñ and &, significant zeros and the complete three-character suffix.
 * Month/day ranges are checked without inventing a calendar, century or age.
 * The verifier is opaque: published special/illustrative values do not justify
 * a universal checksum rejection. Generic keys do not establish fiscal eligibility.
 * [UNSOURCED:mx-rfc-control] All SAT lexical suffixes are accepted without
 * asserting homoclave allocation or ordinary arithmetic validity.
 * Outer SP/HT/LF/CR/VT/FF are tolerated; canonical letters remain exact.
 * Sources, rules and limitations: docs/reference/mx.md#mx-rfc-provenance.
 *
 * @link https://www.sat.gob.mx/sitio_internet/cfd/tipoDatos/tdCFDI/tdCFDI.xsd SAT RFC technical types
 * @link https://www.sat.gob.mx/minisitio/NormatividadRMFyRGCE/index.html Current RMF and annexes
 * @link https://wwwmat.sat.gob.mx/aplicacion/79615/valida-en-linea-rfc%C2%B4s-uno-a-uno-o-de-manera-masiva-hasta-5-mil-registros Separate registration verification
 */
#[NumberType(iso: Iso::MX, kind: Kind::Tax, name: 'Mexican taxpayer identifier (structure only)', localName: 'Registro Federal de Contribuyentes', abbreviation: 'RFC', additionalKinds: [Kind::Person, Kind::Company], id: 'mx.rfc')]
final readonly class Rfc implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidRfcException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[A-ZÑ&0-9]+\z/uD', $normalized) !== 1) {
                throw InvalidRfcException::invalidFormat($normalized);
            }
            // Ñ is one RFC character and two UTF-8 bytes. It is never folded in
            // canonical output; this temporary spelling measures width only.
            $width = strlen(str_replace('Ñ', 'N', $normalized));
            if ($width !== 12 && $width !== 13) {
                throw InvalidRfcException::invalidLength($normalized);
            }
            if (preg_match('/\A[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{2}[0-9A]\z/uD', $normalized) !== 1) {
                throw InvalidRfcException::invalidFormat($normalized);
            }
            $month = (int) substr($normalized, -7, 2);
            $day = (int) substr($normalized, -5, 2);
            if ($month < 1 || $month > 12 || $day < 1 || $day > 31) {
                throw InvalidRfcException::invalidDate($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidRfcException $exception) {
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
        } catch (InvalidRfcException) {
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
        } catch (InvalidRfcException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public function getNameCode(): string
    {
        return substr($this->value, 0, -9);
    }

    public function getDateCode(): string
    {
        return substr($this->value, -9, 6);
    }

    /** The complete SAT homoclave suffix, including its final verifier. */
    public function getHomoclave(): string
    {
        return substr($this->value, -3);
    }

    public function getCheckCharacter(): string
    {
        return substr($this->value, -1);
    }

    public function isGeneric(): bool
    {
        return in_array($this->value, ['XAXX010101000', 'XEXX010101000', 'EXTF900101NI1', 'EXT990101NI1'], true);
    }

    /** Five synthetic incorporation dates for LUNA COBRE SUR under the 2006 SAT legal-person rules. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $scenarios = ['LCS0510151J8', 'LCS0510161J4', 'LCS0510171J0', 'LCS0510181J7', 'LCS0510191J3'];

        return new static($scenarios[Fake::rng($seed)->nextInt(0, 4)]);
    }

    /** Compare the ten prefilled positions only. Differences can occur for the same person. */
    public function sharesCurpPrefix(#[\SensitiveParameter] Curp $curp): ?bool
    {
        $prefix = $this->personalPrefix();

        return $prefix === null ? null : $prefix === substr($curp->value(), 0, 10);
    }

    /** FONACOT portal manual, figure 11. The caller supplies all eight remaining CURP positions. */
    public function toCurpCandidate(
        #[\SensitiveParameter] string $remainingFields,
        #[\SensitiveParameter] DateTimeImmutable $now,
    ): ?Curp {
        if (preg_match('/\A[A-Z0-9]{8}\z/D', $remainingFields) !== 1) {
            throw new InvalidArgumentException('Supply eight uppercase ASCII letters or digits for the remaining CURP positions.');
        }
        $prefix = $this->personalPrefix();

        return $prefix === null ? null : Curp::tryParse($prefix.$remainingFields, $now);
    }

    private function personalPrefix(): ?string
    {
        $name = $this->getNameCode();
        if ($this->isGeneric() || strlen(str_replace('Ñ', 'N', $name)) !== 4) {
            return null;
        }

        return $name.$this->getDateCode();
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] RfcFormat $format = RfcFormat::Raw): string
    {
        return match ($format) {
            RfcFormat::Raw => $this->value,
            RfcFormat::Masked => Mask::window(str_replace('Ñ', 'N', $this->value)),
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
