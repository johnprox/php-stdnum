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
use Stdnum\Kind;
use Stdnum\LU\InvalidLegalMatriculeException;
use Stdnum\LU\LegalMatricule;
use Stdnum\LU\LegalMatriculeFormat;
use Stdnum\LU\LegalMatriculeSeries;
use Stdnum\LU\Matricule;
use Stdnum\Registry\Registry;
use Stdnum\Tests\LU\LegalMatricule\TestVectors;

it('validates legal-person matricule synthetics across years, forms and sequences', function (string $n): void {
    expect(LegalMatricule::isValid($n))->toBeTrue()
        ->and(LegalMatricule::check($n))->toBeNull();
})->with(TestVectors::VALID);

it('normalizes dashes and whitespace', function (string $input, string $canonical): void {
    $m = LegalMatricule::parse($input);

    expect($m->value())->toBe($canonical)
        ->and($m->compact())->toBe($canonical);
})->with(TestVectors::NORMALIZES);

it('accepts the second check-digit series published for sociétés à responsabilité limitée', function (string $n): void {
    // Arrêté ministériel du 30 mars 2022: 12 - r, remainder 2 unassigned, legal
    // form 24 only. Each vector's check digit differs from what the ordinary
    // series would give, so accepting it proves the second branch actually ran.
    expect(LegalMatricule::check($n))->toBeNull()
        ->and(LegalMatricule::parse($n)->series)->toBe(LegalMatriculeSeries::Second)
        ->and(LegalMatricule::parse($n)->corroborations())->toBe([Corroboration::Checksum]);
})->with(TestVectors::SECOND_SERIES);

it('accepts a matricule matching no published series, but corroborates no checksum', function (string $n): void {
    // Art. 1(3) allocations need ministerial approval, not publication, and the
    // government's own roster carries live examples. Calling
    // these invalid is the false negative; reporting the missing evidence is not.
    expect(LegalMatricule::check($n))->toBeNull()
        ->and(LegalMatricule::parse($n)->series)->toBe(LegalMatriculeSeries::Unverified)
        ->and(LegalMatricule::parse($n)->corroborations())->toBe([]);
})->with(TestVectors::UNVERIFIED);

it('rejects a wrong length as InvalidLength', function (string $n): void {
    expect(LegalMatricule::check($n))->toBe(GenericInvalidReason::InvalidLength);
})->with(TestVectors::INVALID_LENGTH);

it('rejects a non-digit or empty value as InvalidFormat', function (string $n): void {
    expect(LegalMatricule::check($n))->toBe(GenericInvalidReason::InvalidFormat);
})->with(TestVectors::INVALID_FORMAT);

it('rejects a legal-form code outside 20..99 as InvalidComponent', function (string $n): void {
    expect(LegalMatricule::check($n))->toBe(GenericInvalidReason::InvalidComponent);
})->with(TestVectors::INVALID_COMPONENT);

it('implements the core contracts and exposes value/compact', function (): void {
    $m = new LegalMatricule('20242000014');

    expect($m)->toBeInstanceOf(Validator::class)
        ->and($m)->toBeInstanceOf(Formattable::class)
        ->and($m)->toBeInstanceOf(Detectable::class)
        ->and($m->value())->toBe('20242000014')
        ->and($m->compact())->toBe('20242000014')
        ->and((string) $m)->toBe('20242000014')
        ->and($m->jsonSerialize())->toBe('20242000014');
});

it('corroborates the mod-11 checksum only (no embedded date)', function (): void {
    expect(LegalMatricule::corroboration())->toBe([Corroboration::Checksum]);
});

it('never reports the ordinary series for a remainder-1 base', function (): void {
    // base 2024200009 -> Σ·w mod 11 = 1, which the RGD says is never assigned
    // under the ordinary rule. The value is still accepted (the check digit is
    // not a decidable validity condition — Legal-entity matricule check series), but no check digit may be
    // credited to the ordinary series.
    foreach (range(0, 9) as $d) {
        expect(LegalMatricule::parse('2024200009'.$d)->series)
            ->not->toBe(LegalMatriculeSeries::Ordinary);
    }
});

it('formats raw / masked', function (): void {
    $m = new LegalMatricule('20242000014');

    expect($m->format())->toBe('20242000014')
        ->and($m->format(LegalMatriculeFormat::Raw))->toBe('20242000014')
        ->and($m->format(LegalMatriculeFormat::Masked))->toBe('202420****4');
});

it('parse throws the typed reason and tryParse returns null on invalid', function (): void {
    expect(fn () => LegalMatricule::parse('20241900013'))->toThrow(InvalidLegalMatriculeException::class);
    expect(LegalMatricule::tryParse('20241900013'))->toBeNull();

    $reason = null;
    try {
        LegalMatricule::parse('20241900013');
    } catch (InvalidLegalMatriculeException $e) {
        $reason = $e->reason;
    }
    expect($reason)->toBe(GenericInvalidReason::InvalidComponent);
});

it('is distinct from the 13-digit natural-person matricule and from the historical 11-digit personal form', function (): void {
    // The 13-digit natural-person Matricule does not accept an 11-digit value...
    expect(LegalMatricule::isValid('20242000014'))->toBeTrue()
        ->and(Matricule::isValid('20242000014'))->toBeFalse()
        // ... and the historical 11-digit NATURAL-person form (month 07 at pos 5-6),
        // though it carries a valid mod-11 check, is InvalidComponent here (not a legal person).
        ->and(LegalMatricule::check('19940705129'))->toBe(GenericInvalidReason::InvalidComponent);
});

it('is registered as a Luxembourg Company + Tax number, distinct from the matricule and the VAT', function (): void {
    Registry::flush();

    $lu = array_column(Registry::byIso(Stdnum\Iso::LU), 'class');
    $company = array_column(Registry::byKind(Kind::Company), 'class');
    $tax = array_column(Registry::byKind(Kind::Tax), 'class');

    expect($lu)->toContain(LegalMatricule::class)
        ->and($lu)->toContain(Matricule::class)
        ->and($lu)->toContain(Stdnum\LU\Vat::class)
        ->and($company)->toContain(LegalMatricule::class)
        ->and($tax)->toContain(LegalMatricule::class);
});

it('rejects sequence 0000, which the ordinary scheme excludes', function (string $value): void {
    // Art. 1(2)(c) ranges the sequence 0001..9999. Art. 1(3) permits the
    // state IT centre to allocate on minister-approved ALTERNATIVE criteria that
    // are unpublished, so a 0000 assignment under that provision cannot be
    // excluded -- it is declared as an unsupported format rather than admitted
    // here (see Registry\UnsupportedIdentifiers).
    expect(LegalMatricule::isValid($value))->toBeFalse();
})->with(TestVectors::SEQUENCE_ZERO);

it('credits the ordinary legal-person series on either side of the excluded remainder', function (string $number): void {
    // RGD of 16 March 1994, Art. 1. Form 20 cannot take the second series.
    $matricule = LegalMatricule::parse($number);
    expect($matricule->series)->toBe(LegalMatriculeSeries::Ordinary)
        ->and($matricule->corroborations())->toBe([Corroboration::Checksum]);
})->with([
    'sum 44, remainder 0, digit 0' => ['20242000030'],
    'sum 46, remainder 2, digit 9' => ['20242000049'],
]);
