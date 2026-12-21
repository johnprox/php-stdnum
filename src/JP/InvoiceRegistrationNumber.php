<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\JP;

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
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Japan's qualified invoice issuer registration number, including noncorporate issuers (docs/reference/jp.md#jp-invoice-registration-number-provenance).
 * [UNSOURCED:jp-invoice-registration-universal-formation] No common rejecting control for the two allocation routes.
 */
#[NumberType(iso: Iso::JP, kind: Kind::Vat, name: 'Japanese qualified invoice issuer registration number', localName: '適格請求書発行事業者の登録番号', additionalKinds: [Kind::Tax, Kind::Person, Kind::Company], id: 'jp.invoice_registration_number')]
final readonly class InvoiceRegistrationNumber implements Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** NTA's sample qualified invoice and simplified receipt, in brochure order. */
    private const array EXAMPLES = ['T1234567890123', 'T2345678901234'];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidInvoiceRegistrationNumberException::inputTooLarge($value);
        }
        // NTA Q&A 18 permits full-width print and a single hyphen immediately after T.
        $printed = strtr($value, [
            'Ｔ' => 'T', '－' => '-', '０' => '0', '１' => '1', '２' => '2', '３' => '3',
            '４' => '4', '５' => '5', '６' => '6', '７' => '7', '８' => '8', '９' => '9',
        ]);
        if (preg_match('/\AT-?([0-9]+)\z/D', $printed, $matches) !== 1) {
            throw InvalidInvoiceRegistrationNumberException::invalidFormat($value);
        }
        if (strlen($matches[1]) !== 13) {
            throw InvalidInvoiceRegistrationNumberException::invalidLength($value);
        }
        $this->number = new SensitiveParameterValue('T'.$matches[1]);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidInvoiceRegistrationNumberException) {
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
        } catch (InvalidInvoiceRegistrationNumberException $exception) {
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
        return new static(self::EXAMPLES[Fake::rng($seed)->nextInt(0, count(self::EXAMPLES) - 1)]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('InvoiceRegistrationNumber has no canonical text.');
        }

        return $value;
    }

    /** Use only for the Corporate Number route of NTA Q&A 18. A passing control cannot identify the route. */
    public function toCorporateNumberCandidate(): ?CorporateNumber
    {
        return CorporateNumber::tryParse(substr($this->value(), 1));
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] InvoiceRegistrationNumberFormat $format = InvoiceRegistrationNumberFormat::Raw): string
    {
        return match ($format) {
            InvoiceRegistrationNumberFormat::Raw => $this->value(),
            InvoiceRegistrationNumberFormat::Masked => Mask::window($this->value()),
            InvoiceRegistrationNumberFormat::Separated => 'T-'.substr($this->value(), 1),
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
