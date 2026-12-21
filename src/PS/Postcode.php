<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PS;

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

/**
 * Palestinian postcode. Structural validation and lexical generation (docs/reference/ps.md#ps-postcode-provenance).
 *
 * @link https://mjr.ogb.gov.ps/Decrees/ViewText/32052
 */
#[NumberType(iso: Iso::PS, kind: Kind::PostalRouting, name: 'Palestinian postcode', localName: 'الرمز البريدي', id: 'ps.postcode')]
final readonly class Postcode implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use PostalValue;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPostcodeException::inputTooLarge($value);
        }
        if (preg_match('/\AP([0-9]+)\z/iD', $value, $matches) !== 1) {
            throw new InvalidPostcodeException($value, GenericInvalidReason::InvalidFormat, 'The Palestinian postcode requires P followed by ASCII digits.');
        }
        $digits = $matches[1];
        if (strlen($digits) !== 3 && strlen($digits) !== 7) {
            throw new InvalidPostcodeException($value, GenericInvalidReason::InvalidLength, 'The Palestinian postcode requires three area digits and optionally four delivery-point digits.');
        }
        if ($digits[0] === '0') {
            throw new InvalidPostcodeException($value, GenericInvalidReason::InvalidComponent, 'Palestinian postal areas range from P100 to P999.');
        }
        $this->value = 'P'.$digits;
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
        return new static(sprintf('P610%04d', Fake::rng($seed)->nextInt(0, 9999)));
    }

    /** Keep P and the three postal area digits. */
    public function toArea(): self
    {
        return new self(substr($this->value, 0, 4));
    }

    /** Supply or replace the four-digit suffix without inferring an assignment. */
    public function withDeliveryPoint(#[\SensitiveParameter] string $deliveryPoint): self
    {
        if (preg_match('/\A[0-9]{4}\z/D', $deliveryPoint) !== 1) {
            throw new InvalidArgumentException('A Palestinian delivery point requires exactly four ASCII digits.');
        }

        return new self(substr($this->value, 0, 4).$deliveryPoint);
    }

    public function format(#[\SensitiveParameter] PostalFormat $format = PostalFormat::Raw): string
    {
        return NumericPostalCode::format($this->value, $format);
    }
}
