<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\Validator;
use Stdnum\GenericInvalidReason;
use Stdnum\GR\Amka;
use Stdnum\GR\AmkaFormat;
use Stdnum\GR\InvalidAmkaException;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\Registry;
use Stdnum\Tests\GR\Amka\TestVectors;

it('validates AMKA synthetics', function (string $id): void {
    expect(Amka::isValid($id))->toBeTrue()
        ->and(Amka::check($id))->toBeNull();
})->with(TestVectors::VALID);

it('normalizes whitespace and dashes', function (string $input, string $canonical): void {
    $id = Amka::parse($input);

    expect($id->value())->toBe($canonical)
        ->and($id->compact())->toBe($canonical);
})->with(TestVectors::NORMALIZES);

it('rejects a wrong Luhn check digit as InvalidChecksum', function (string $id): void {
    expect(Amka::check($id))->toBe(GenericInvalidReason::InvalidChecksum);
})->with(TestVectors::INVALID_CHECKSUM);

it('rejects a wrong length as InvalidLength', function (string $id): void {
    expect(Amka::check($id))->toBe(GenericInvalidReason::InvalidLength);
})->with(TestVectors::INVALID_LENGTH);

it('rejects a non-digit value as InvalidFormat', function (string $id): void {
    expect(Amka::check($id))->toBe(GenericInvalidReason::InvalidFormat);
})->with(TestVectors::INVALID_FORMAT);

it('rejects a DDMMYY prefix that is not a real calendar date as InvalidDate', function (string $id): void {
    expect(Amka::check($id))->toBe(GenericInvalidReason::InvalidDate);
})->with(TestVectors::INVALID_DATE);

it('implements the core contracts and exposes value/compact', function (): void {
    $id = new Amka('01013021512');

    expect($id)->toBeInstanceOf(Validator::class)
        ->and($id)->toBeInstanceOf(Formattable::class)
        ->and($id)->toBeInstanceOf(Detectable::class)
        ->and($id->value())->toBe('01013021512')
        ->and($id->compact())->toBe('01013021512')
        ->and((string) $id)->toBe('01013021512')
        ->and($id->jsonSerialize())->toBe('01013021512');
});

it('corroborates the checksum and the embedded date', function (): void {
    expect(Amka::corroboration())->toBe([Corroboration::Checksum, Corroboration::EmbeddedDate]);
});

it('formats raw / masked', function (): void {
    $id = new Amka('01013021512');

    expect($id->format())->toBe('01013021512')
        ->and($id->format(AmkaFormat::Raw))->toBe('01013021512')
        ->and($id->format(AmkaFormat::Masked))->toBe('******21512');
});

it('parse throws the typed reason and tryParse returns null on invalid', function (): void {
    expect(fn () => Amka::parse('01013021513'))->toThrow(InvalidAmkaException::class);
    expect(Amka::tryParse('01013021513'))->toBeNull();

    $reason = null;
    try {
        Amka::parse('01013021513');
    } catch (InvalidAmkaException $e) {
        $reason = $e->reason;
    }
    expect($reason)->toBe(GenericInvalidReason::InvalidChecksum);
});

it('is registered as a Person-only number (the AFM tax number is separate)', function (): void {
    Registry::flush();

    $person = array_column(Registry::byKind(Kind::Person), 'class');
    $tax = array_column(Registry::byKind(Kind::Tax), 'class');

    expect($person)->toContain(Amka::class)
        ->and($tax)->not->toContain(Amka::class);
});

it('is distinct from the GR VAT number', function (): void {
    Registry::flush();

    $gr = array_column(Registry::byIso(Iso::GR), 'class');

    expect($gr)->toContain(Amka::class)
        ->and($gr)->toContain(Stdnum\GR\Vat::class);
});

it('resolves AMKA leap days independently of the first sequence digit', function (): void {
    // Synthetic Luhn words. The adjacent three digits 241 and 232 reverse the leap test.
    expect(Amka::check('29022410004'))->toBeNull()
        ->and(Amka::check('29022320005'))->toBe(GenericInvalidReason::InvalidDate);
});
