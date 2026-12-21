<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Global\Internal\GtinChecksum;
use Stdnum\Global\Internal\Isbn10Checksum;
use Stdnum\Global\Internal\IsbnFaker;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * ISBN-13 structure,978/979 book prefixes and GS1 MOD10;9790 belongs to ISMN.
 * [UNSOURCED:global-isbn13-allocation-unchecked] accepts arithmetic bodies
 * without group/publisher allocation, title identity or book existence checks.
 * Rules, sources and limits: docs/reference/publications-and-products.md#global-isbn13-provenance.
 *
 * @link https://www.isbn-international.org/content/isbn-users-manual/29?lang=en Users Manual7, section5 and AppendixA1.1
 * @link https://ismn-international.org/ismn/the-ismn/ Separate9790 ISMN identity
 * @link https://www.isbn-international.org/index.php/content/changes-united-states-isbn-prefixes No979-to-10 counterpart
 * @link https://www.isbn-international.org/range_file_generation Restricted range-data republication
 */
#[GlobalNumberType(kind: Kind::Product, name: 'International Standard Book Number (ISBN-13)', abbreviation: 'ISBN-13', id: 'global.isbn13')]
final readonly class Isbn13 implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidIsbn13Exception::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+(?:[- ][0-9]+)*\z/D', $normalized) !== 1) {
                throw InvalidIsbn13Exception::invalidFormat($normalized);
            }
            $normalized = strtr($normalized, [' ' => '', '-' => '']);
            if (strlen($normalized) !== 13) {
                throw InvalidIsbn13Exception::invalidLength($normalized);
            }
            if ((! str_starts_with($normalized, '978') && ! str_starts_with($normalized, '979'))
                || str_starts_with($normalized, '9790')) {
                throw InvalidIsbn13Exception::invalidComponent($normalized);
            }
            if (! GtinChecksum::isValid($normalized)) {
                throw InvalidIsbn13Exception::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidIsbn13Exception $exception) {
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
        } catch (InvalidIsbn13Exception) {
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
        } catch (InvalidIsbn13Exception $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Mathematical control only, never publisher allocation or publication identity. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** 978/group-0-shaped body and GS1 control only; now is ignored. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(IsbnFaker::build13(Fake::rng($seed)));
    }

    /** Arithmetic counterpart only for978;979 has no ISBN-10 counterpart. */
    public function toIsbn10(): ?Isbn10
    {
        if (! str_starts_with($this->value, '978')) {
            return null;
        }
        $body = substr($this->value, 3, 9);

        return new Isbn10($body.Isbn10Checksum::checkDigit($body));
    }

    /** The GS1 book representation has the same digits and check. */
    public function toGtin13(): Gtin13
    {
        return new Gtin13($this->value);
    }

    /** Construct ISBN-A syntax with an externally established publisher boundary. */
    public function toIsbnA(#[\SensitiveParameter] string $groupAndPublisher): Doi
    {
        $length = strlen($groupAndPublisher);
        if ($length < 3 || $length > 8 || $groupAndPublisher !== substr($this->value, 3, $length)) {
            throw new InvalidArgumentException('ISBN-A requires the matching 3 to 8 group and publisher digits after 978 or 979.');
        }

        return new Doi('10.'.substr($this->value, 0, 3).'.'.$groupAndPublisher.'/'.substr($this->value, 3 + $length));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] Isbn13Format $format = Isbn13Format::Raw): string
    {
        return match ($format) {
            Isbn13Format::Raw => $this->value,
            Isbn13Format::Masked => Mask::window($this->value, 1, 11),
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
