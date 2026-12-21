<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NP;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\GenericInvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Postal\Internal\NumericPostalCode;
use Stdnum\Postal\PostalFormat;
use Stdnum\Postal\PostalValue;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stringable;

/** @see docs/reference/np.md#np-postal-code-provenance */
#[NumberType(iso: Iso::NP, kind: Kind::PostalRouting, name: 'Nepalese postal code', localName: 'पोष्टल कोड', id: 'np.postal_code')]
final readonly class PostalCode implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use PostalValue;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPostalCodeException::inputTooLarge($value);
        }
        if (preg_match('/\A(?:[0-9]+|[०-९]+)\z/uD', $value) !== 1) {
            throw new InvalidPostalCodeException($value, GenericInvalidReason::InvalidFormat, 'Nepalese postal codes require decimal digits in one supported script.');
        }
        $digits = strtr($value, [
            '०' => '0', '१' => '1', '२' => '2', '३' => '3', '४' => '4',
            '५' => '5', '६' => '6', '७' => '7', '८' => '8', '९' => '9',
        ]);
        $length = strlen($digits);
        if ($length !== 5 && $length !== 7) {
            throw new InvalidPostalCodeException($value, GenericInvalidReason::InvalidLength, 'Nepalese postal codes require five or seven digits.');
        }
        if ($digits[0] < '1' || $digits[0] > '7' || ($length === 7 && str_ends_with($digits, '00'))) {
            throw new InvalidPostalCodeException($value, GenericInvalidReason::InvalidComponent, 'Nepalese postal codes require a region from 1 through 7 and a positive ward number where present.');
        }
        $this->value = $digits;
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::RegionTable];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(sprintf('%07d', Fake::rng($seed)->nextInt(1_010_601, 1_010_611)));
    }

    /** Five digits starting with 1–5 could be a historical post-office code. */
    public function toLocalLevel(): ?self
    {
        if (strlen($this->value) === 5 && $this->value[0] <= '5') {
            return null;
        }

        return new self(substr($this->value, 0, 5));
    }

    /** Supply or replace the ward only for a known federal local-level prefix. */
    public function withFederalWard(#[\SensitiveParameter] string $wardCode): self
    {
        if (preg_match('/\A[0-9]{2}\z/D', $wardCode) !== 1 || $wardCode === '00') {
            throw new InvalidArgumentException('A Nepalese ward code requires two ASCII digits from 01 to 99.');
        }

        return new self(substr($this->value, 0, 5).$wardCode);
    }

    public function format(#[\SensitiveParameter] PostalFormat $format = PostalFormat::Raw): string
    {
        return NumericPostalCode::format($this->value, $format);
    }
}
