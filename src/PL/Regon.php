<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PL;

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
use Stdnum\PL\Internal\RegonChecksum;
use Stdnum\PL\Internal\RegonFaker;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Polish statistical REGON identity: nine entity or fourteen local-unit digits.
 * Local units contain the complete, independently checked parent REGON, four
 * opaque ordinal digits and their own separate MOD11 control. Leading zeros
 * remain significant text. No NIP, VAT registration or business status is inferred.
 *
 * Allocation is deliberately unchecked [UNSOURCED:pl-regon-allocation-unchecked]:
 * structural controls do not establish issuance, including zero bodies/ordinals.
 * Rules, sources and limitations: docs/reference/pl.md#pl-regon-provenance.
 *
 * @link https://eli.gov.pl/api/acts/DU/2015/2009/text.html Regulation of30November2015, section12(3),(8), entity/local-unit formation
 * @link https://stat.gov.pl/en/metainformation/glossary/terms-used-in-official-statistics/2963,term.html GUS — REGON identity and components
 * @link https://bip.stat.gov.pl/en/regon/subjects-and-data-included-in-the-register/ GUS — register scope
 * @link https://wyszukiwarkaregon.stat.gov.pl/appBIR/scripts/appBir251114o2.js GUS BIR isRegonValid — both weight vectors, remainder10to0 and parent check
 */
#[NumberType(
    iso: Iso::PL,
    kind: Kind::Company,
    name: 'Polish statistical registration number',
    localName: 'numer identyfikacyjny REGON',
    abbreviation: 'REGON',
    id: 'pl.regon',
)]
final readonly class Regon implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidRegonException::inputTooLarge($value);
            }

            $normalized = trim($value, " \t\r\n\v\f");
            if (! ctype_digit($normalized)) {
                throw InvalidRegonException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9 && strlen($normalized) !== 14) {
                throw InvalidRegonException::invalidLength($normalized);
            }
            if (RegonChecksum::digit(substr($normalized, 0, 8)) !== substr($normalized, 8, 1)) {
                throw InvalidRegonException::invalidChecksum($normalized);
            }
            if (strlen($normalized) === 14 && RegonChecksum::digit(substr($normalized, 0, 13)) !== substr($normalized, 13, 1)) {
                throw InvalidRegonException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidRegonException $error) {
            throw $error->forInput($value);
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
        } catch (InvalidRegonException) {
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
        } catch (InvalidRegonException $error) {
            return $error->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Source-constrained structure only; ignored clocks and no allocation claim. */
    public static function fake(
        #[\SensitiveParameter] bool $localUnit = false,
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(RegonFaker::build(Fake::rng($seed), $localUnit));
    }

    public function getParentRegon(): string
    {
        return substr($this->value, 0, 9);
    }

    public function getLocalUnit(): ?string
    {
        return strlen($this->value) === 14 ? substr($this->value, 9, 4) : null;
    }

    public function getCheckDigit(): string
    {
        return substr($this->value, -1);
    }

    /** Return the nine-digit parent, losing any local unit ordinal and its control. */
    public function toEntity(): self
    {
        return new self($this->getParentRegon());
    }

    /** Replace the four-digit ordinal and compute the local unit control from the parent. */
    public function withLocalUnit(#[\SensitiveParameter] string $ordinal): self
    {
        if (preg_match('/\A[0-9]{4}\z/', $ordinal) !== 1) {
            throw new InvalidArgumentException('A REGON local unit ordinal requires four ASCII digits.');
        }

        $body = $this->getParentRegon().$ordinal;

        return new self($body.RegonChecksum::digit($body));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] RegonFormat $format = RegonFormat::Raw): string
    {
        return match ($format) {
            RegonFormat::Raw => $this->value,
            RegonFormat::Masked => Mask::window($this->value),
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
