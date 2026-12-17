<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\Validator;
use Stdnum\ES\Dni;
use Stdnum\ES\DniFormat;
use Stdnum\ES\Internal\DniControl;
use Stdnum\ES\InvalidDniException;
use Stdnum\GenericInvalidReason;
use Stdnum\Kind;
use Stdnum\Registry\Registry;
use Stdnum\Tests\ES\Dni\TestVectors;

it('validates DNI and NIE synthetics', function (string $dni): void {
    expect(Dni::isValid($dni))->toBeTrue()
        ->and(Dni::check($dni))->toBeNull();
})->with(TestVectors::VALID);

it('normalizes separators, whitespace and case', function (string $input, string $canonical): void {
    $dni = Dni::parse($input);

    expect($dni->value())->toBe($canonical)
        ->and($dni->compact())->toBe($canonical);
})->with(TestVectors::NORMALIZES);

it('rejects a wrong control letter (or trailing digit) as InvalidChecksum', function (string $dni): void {
    expect(Dni::check($dni))->toBe(GenericInvalidReason::InvalidChecksum);
})->with(TestVectors::INVALID_CHECKSUM);

it('rejects a wrong length as InvalidLength', function (string $dni): void {
    expect(Dni::check($dni))->toBe(GenericInvalidReason::InvalidLength);
})->with(TestVectors::INVALID_LENGTH);

it('rejects a wrong character class (incl. K/L/M NIFs) as InvalidFormat', function (string $dni): void {
    expect(Dni::check($dni))->toBe(GenericInvalidReason::InvalidFormat);
})->with(TestVectors::INVALID_FORMAT);

it('implements the core contracts and exposes value/compact', function (): void {
    $dni = new Dni('12345678Z');

    expect($dni)->toBeInstanceOf(Validator::class)
        ->and($dni)->toBeInstanceOf(Formattable::class)
        ->and($dni)->toBeInstanceOf(Detectable::class)
        ->and($dni->value())->toBe('12345678Z')
        ->and($dni->compact())->toBe('12345678Z')
        ->and((string) $dni)->toBe('12345678Z')
        ->and($dni->jsonSerialize())->toBe('12345678Z');
});

it('corroborates the checksum only (no embedded date)', function (): void {
    expect(Dni::corroboration())->toBe([Corroboration::Checksum]);
});

it('formats raw / masked / separated', function (): void {
    $dni = new Dni('12345678Z');

    expect($dni->format())->toBe('12345678Z')
        ->and($dni->format(DniFormat::Raw))->toBe('12345678Z')
        ->and($dni->format(DniFormat::Masked))->toBe('1*******Z')
        ->and($dni->format(DniFormat::Separated))->toBe('12345678-Z');
});

it('parse throws the typed reason and tryParse returns null on invalid', function (): void {
    expect(fn () => Dni::parse('12345678A'))->toThrow(InvalidDniException::class);
    expect(Dni::tryParse('12345678A'))->toBeNull();

    $reason = null;
    try {
        Dni::parse('12345678A');
    } catch (InvalidDniException $e) {
        $reason = $e->reason;
    }
    expect($reason)->toBe(GenericInvalidReason::InvalidChecksum);
});

it('shares the mod-23 control mechanism with ES\Vat (Portability and shared primitives extraction)', function (): void {
    // The DNI body 12345678 -> Z; the same mechanism backs the NIF-based ES VAT.
    expect(DniControl::letter('12345678'))->toBe('Z')
        ->and(DniControl::letter('00000000'))->toBe('T');
});

it('is registered as a dual-facet Person + Tax number (the DNI/NIE is the NIF)', function (): void {
    Registry::flush();

    $person = array_column(Registry::byKind(Kind::Person), 'class');
    $tax = array_column(Registry::byKind(Kind::Tax), 'class');

    expect($person)->toContain(Dni::class)
        ->and($tax)->toContain(Dni::class);
});

it('classifies an out-of-alphabet DNI character before checking width', function (): void {
    expect(Dni::check('?'))->toBe(GenericInvalidReason::InvalidFormat);
});

it('keeps the NIE letter separate from its seven digits and the DNI eight', function (string $input, ?string $prefix, string $digits, string $control): void {
    // Spain §II. The X series and leading DNI zero share the same control calculation.
    $number = Dni::parse($input);
    expect($number->getNiePrefix())->toBe($prefix)
        ->and($number->getRegistrationDigits())->toBe($digits)
        ->and($number->getControlLetter())->toBe($control)
        ->and($number->jsonSerialize())->toBe($prefix.$digits.$control);
})->with([
    ['00000001-R', null, '00000001', 'R'],
    ['70000001F', null, '70000001', 'F'],
    ['x 0000001-r', 'X', '0000001', 'R'],
    ['Y0000000Z', 'Y', '0000000', 'Z'],
    ['z0000000-m', 'Z', '0000000', 'M'],
]);
