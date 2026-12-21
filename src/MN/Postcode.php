<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MN;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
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

/** @see docs/reference/mn.md#mn-postcode-provenance */
#[NumberType(iso: Iso::MN, kind: Kind::PostalRouting, name: 'Mongolian postcode', localName: 'Шуудангийн нэгдсэн код', id: 'mn.postcode')]
final readonly class Postcode implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use PostalValue;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPostcodeException::inputTooLarge($value);
        }
        if (preg_match('/\A([0-9]{5})-([0-9]{4})\z/D', $value, $parts) === 1) {
            $this->value = $parts[1].$parts[2];

            return;
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw new InvalidPostcodeException($value, GenericInvalidReason::InvalidFormat, 'Mongolian postcodes require ASCII digits with an optional hyphen before a four-digit building suffix.');
        }
        if (! in_array(strlen($value), [5, 9], true)) {
            throw new InvalidPostcodeException($value, GenericInvalidReason::InvalidLength, 'Mongolian postcodes contain five or nine digits.');
        }
        $this->value = $value;
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(sprintf('%05d', Fake::rng($seed)->nextInt(15_000, 15_999)));
    }

    /** Keep the five-digit zoning code. */
    public function toZone(): self
    {
        return new self(substr($this->value, 0, 5));
    }

    /** Supply or replace the four-digit suffix without inferring an assignment. */
    public function withBuilding(#[\SensitiveParameter] string $buildingCode): self
    {
        if (preg_match('/\A[0-9]{4}\z/D', $buildingCode) !== 1) {
            throw new InvalidArgumentException('A Mongolian building suffix requires exactly four ASCII digits.');
        }

        return new self(substr($this->value, 0, 5).$buildingCode);
    }

    public function format(#[\SensitiveParameter] PostalFormat $format = PostalFormat::Raw): string
    {
        if ($format === PostalFormat::Separated && strlen($this->value) === 9) {
            return NumericPostalCode::format($this->value, $format, split: 5);
        }

        return NumericPostalCode::format($this->value, $format);
    }
}
