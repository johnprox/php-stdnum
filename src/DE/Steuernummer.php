<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DE;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\DE\Internal\SteuernummerControl;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Nationwide ELSTER representation of the tax case number, de.steuernummer. */
#[NumberType(iso: Iso::DE, kind: Kind::Tax, name: 'German tax number (ELSTER representation)', localName: 'Steuernummer', id: 'de.steuernummer')]
final readonly class Steuernummer implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** One published training or test tax office example per Land, ELSTER table 4-1. */
    private const TEST_NUMBERS = [
        '2866081508156', '9198081508152', '1197081508154', '3098081508157',
        '2497012301233', '2293081508150', '2653081508158', '4098081508157',
        '2388081508158', '5400081508159', '2799081508152', '1096081508187',
        '3248081508156', '3198081508152', '2138081508154', '4198081508152',
    ];

    private SensitiveParameterValue $number;

    public function __construct(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ) {
        if (InputBound::exceeds($value)) {
            throw InvalidSteuernummerException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidSteuernummerException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidSteuernummerException::invalidLength($value);
        }
        if ($value[4] !== '0') {
            throw InvalidSteuernummerException::invalidComponent($value);
        }
        if ($policy === SteuernummerPolicy::Elster2026Checksum) {
            $digit = SteuernummerControl::expected($value);
            if ($digit === null) {
                throw InvalidSteuernummerException::unknownProcedure($value);
            }
            if ($digit !== (int) $value[12]) {
                throw InvalidSteuernummerException::invalidChecksum($value);
            }
        }
        $this->number = new SensitiveParameterValue($value);
    }

    public static function parse(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): self {
        return new self($value, $policy);
    }

    public static function tryParse(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): ?self {
        try {
            return new self($value, $policy);
        } catch (InvalidSteuernummerException) {
            return null;
        }
    }

    public static function isValid(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): bool {
        return self::tryParse($value, $policy) !== null;
    }

    public static function check(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): ?InvalidReason {
        try {
            new self($value, $policy);

            return null;
        } catch (InvalidSteuernummerException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $index = Fake::rng($seed)->nextInt(0, count(self::TEST_NUMBERS) - 1);

        return new static(self::TEST_NUMBERS[$index]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Steuernummer has no canonical text.');
        }

        return $value;
    }

    /** Four supplied digits, possibly an unknown office under the structural policy. */
    public function taxOfficeNumber(): string
    {
        return substr($this->value(), 0, 4);
    }

    public function districtNumber(): ?string
    {
        $width = $this->districtWidth();

        return $width === null ? null : substr($this->value(), 5, $width);
    }

    public function distinguishingNumber(): ?string
    {
        $width = $this->districtWidth();

        return $width === null ? null : substr($this->value(), 5 + $width, 7 - $width);
    }

    /** As supplied, including under the structural policy. */
    public function checkDigit(): string
    {
        return $this->value()[12];
    }

    /** ELSTER Bundesschema. The layout is independent of the control procedure. */
    private function districtWidth(): ?int
    {
        $office = $this->taxOfficeNumber();

        return match ($office[0]) {
            '5' => 4,
            '1', '3', '4', '9' => 3,
            '2' => in_array($office[1], ['1', '2', '3', '4', '6', '7', '8'], true) ? 3 : null,
            default => null,
        };
    }

    /**
     * ELSTER Standardschema der Länder. BZSt CRS part 4 §5 supplies the
     * distinguishing office digits where multiple Länder share a layout.
     *
     * @return array{string, string}|null Federal prefix and corresponding local prefix.
     */
    private static function landPrefixes(#[\SensitiveParameter] string $land): ?array
    {
        return match ($land) {
            'BW' => ['28', ''],
            'BY' => ['9', ''],
            'BE' => ['11', ''],
            'BB' => ['30', '0'],
            'HB' => ['24', ''],
            'HH' => ['22', ''],
            'HE' => ['26', '0'],
            'MV' => ['40', '0'],
            'NI' => ['23', ''],
            'NW' => ['5', ''],
            'RP' => ['27', ''],
            'SL' => ['10', '0'],
            'SN' => ['32', '2'],
            'ST' => ['31', '1'],
            'SH' => ['21', ''],
            'TH' => ['41', '1'],
            default => null,
        };
    }

    /** Standard three-group Land spelling, independent of the checksum policy. */
    public function toLandFormat(#[\SensitiveParameter] string $land): ?string
    {
        $prefixes = self::landPrefixes($land);
        if ($prefixes === null || ! str_starts_with($this->taxOfficeNumber(), $prefixes[0])) {
            return null;
        }
        [$federal, $local] = $prefixes;
        $office = $local.substr($this->taxOfficeNumber(), strlen($federal));

        return $office.'/'.$this->districtNumber().'/'.$this->distinguishingNumber().$this->checkDigit();
    }

    /** ELSTER §4 also documents notice spellings distinct from the Land standard. */
    public static function tryFromLandFormat(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] string $land,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
        #[\SensitiveParameter] ?string $taxOfficeNumber = null,
    ): ?self {
        $prefixes = self::landPrefixes($land);
        if ($prefixes === null || strlen($value) > 13 || ($taxOfficeNumber !== null && strlen($taxOfficeNumber) !== 4)) {
            return null;
        }
        if ($land === 'BY' && $taxOfficeNumber !== null && preg_match('~\A[0-9]{3}/[0-9]{5}\z~D', $value) === 1) {
            $value = substr($taxOfficeNumber, 1).'/'.$value;
        }

        // Check the original separators against the exact supported forms below.
        [$federal, $local] = $prefixes;
        $digits = str_replace(['/', ' '], '', $value);
        if (! ctype_digit($digits) || ! str_starts_with($digits, $local)) {
            return null;
        }
        $office = $federal.substr($digits, strlen($local), -8);
        if (strlen($office) !== 4 || ($taxOfficeNumber !== null && $office !== $taxOfficeNumber)) {
            return null;
        }
        $number = self::tryParse($office.'0'.substr($digits, -8), $policy);
        $standard = $number?->toLandFormat($land);
        if ($standard === null) {
            return null;
        }
        $notice = match ($land) {
            'BW' => substr_replace($standard, '', 2, 1),
            'HB', 'HE', 'SH' => str_replace('/', ' ', $standard),
            'RP' => substr_replace($standard, '/', -1, 0),
            default => null,
        };

        return $standard === $value || $notice === $value ? $number : null;
    }

    /** BZSt Country-by-Country Reporting uses the complete office without ELSTER's fixed zero. */
    public function toCbcrFormat(#[\SensitiveParameter] string $land): ?string
    {
        $prefixes = self::landPrefixes($land);
        if ($prefixes === null || ! str_starts_with($this->taxOfficeNumber(), $prefixes[0])) {
            return null;
        }

        return $this->taxOfficeNumber().substr($this->value(), 5);
    }

    /** Accept twelve compact digits or the exact slash groups in the BZSt table. */
    public static function tryFromCbcrFormat(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] string $land,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): ?self {
        $prefixes = self::landPrefixes($land);
        if ($prefixes === null || ! str_starts_with($value, $prefixes[0]) || strlen($value) > 14) {
            return null;
        }
        $grouped = $land === 'NW' ? '~\A[0-9]{4}/[0-9]{4}/[0-9]{4}\z~D' : '~\A[0-9]{4}/[0-9]{3}/[0-9]{5}\z~D';
        if (preg_match($grouped, $value) === 1) {
            $value = str_replace('/', '', $value);
        }
        if (strlen($value) !== 12 || ! ctype_digit($value)) {
            return null;
        }

        return self::tryParse(substr_replace($value, '0', 4, 0), $policy);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] SteuernummerFormat $format = SteuernummerFormat::Raw): string
    {
        return match ($format) {
            SteuernummerFormat::Raw => $this->value(),
            SteuernummerFormat::Masked => Mask::window($this->value()),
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
