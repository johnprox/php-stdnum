<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\FR\Siren;
use Stdnum\FR\Siret;
use Stdnum\FR\Vat;

// Independent national vectors in IdentifierSamples. Vero, ESTV, Brønnøysund
// and Skatteverket specify which designation or suffix belongs to each field.
it('builds a national VAT spelling and recovers its business component', function (string $class, string $input, string $type, string $text, string $reverse): void {
    $id = new $class($input);
    $before = serialize($id);
    $vat = $id->toVat();
    expect($vat)->toBeInstanceOf($type)
        ->and($vat->value())->toBe($text)
        ->and($vat->$reverse())->toEqual($id)
        ->and((new $type($text))->$reverse()->toVat()->value())->toBe($text)
        ->and(serialize($id))->toBe($before);
})->with([
    [Stdnum\FI\Ytunnus::class, '3000000-1', Stdnum\FI\Vat::class, '30000001', 'toYtunnus'],
    [Stdnum\CH\Uid::class, 'CHE-000.000.017', Stdnum\CH\Vat::class, 'CHE000000017MWST', 'toUid'],
    [Stdnum\NO\Organisasjonsnummer::class, '100 000 008', Stdnum\NO\Vat::class, '100000008MVA', 'toOrganisasjonsnummer'],
    [Stdnum\SE\Orgnr::class, '16002000-0006', Stdnum\SE\Vat::class, '002000000601', 'toOrgnr'],
]);

it('preserves canonical identity across Swiss language and Norwegian export spellings', function (): void {
    foreach (['MWST', 'TVA', 'IVA'] as $label) {
        expect((new Stdnum\CH\Vat('CHE-000.000.017 '.$label))->toUid()->value())->toBe('CHE000000017');
    }
    expect((new Stdnum\NO\Vat('NO 000 000 019 MVA (VAT)'))->toOrganisasjonsnummer()->value())->toBe('000000019');
});

it('keeps the explicit century for a Swedish sole trader separate from the organisation route', function (): void {
    $now = new DateTimeImmutable('2026-01-01 UTC');
    $personal = new Stdnum\SE\Personnummer('198803208472', $now);
    $vat = $personal->toVat();
    expect($vat->value())->toBe('880320847201')
        ->and($vat->toOrgnr())->toBeNull()
        ->and($vat->toPersonnummer('19', $now)?->value())->toBe($personal->value())
        ->and($vat->toPersonnummer('20', $now))->toBeNull()
        ->and((new Stdnum\SE\Vat('002000000601'))->toPersonnummer('19', $now))->toBeNull()
        ->and(fn () => $vat->toPersonnummer('1', $now))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $vat->toPersonnummer('A9', $now))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $vat->toPersonnummer('', $now))->toThrow(InvalidArgumentException::class);
});

it('uses the entire NIC including its supplied control and the La Poste exception', function (): void {
    $siren = new Siren('001 234 566');
    $siret = $siren->toSiret('00014');
    expect($siret)->toBeInstanceOf(Siret::class)
        ->and($siret->value())->toBe('00123456600014')
        ->and($siret->toSiren())->toEqual($siren)
        ->and($siret->toSiren()->toSiret($siret->nic))->toEqual($siret)
        ->and((new Siren('356000000'))->toSiret('00001')->value())->toBe('35600000000001')
        ->and(fn () => $siren->toSiret('00015'))->toThrow(Stdnum\FR\InvalidSiretException::class);
    foreach (['14', ' 00014', '00014 ', '１２３４５', '00014'."\n"] as $nic) {
        expect(fn () => $siren->toSiret($nic))->toThrow(InvalidArgumentException::class);
    }
});

it('separates the supplied French key from the numeric candidate and guards pseudo-bodies', function (): void {
    // (3 × 1234566 + 12) mod 97 = 56. Body 700000004 fails Luhn despite key 76.
    $siren = new Siren('001234566');
    expect($siren->toNumericVatCandidate()?->value())->toBe('56001234566')
        ->and($siren->toVat('FR')->value())->toBe('FR001234566')
        ->and((new Vat('FRFR001234566'))->toSiren())->toEqual($siren)
        ->and((new Vat('56001234566'))->toSiren())->toEqual($siren)
        ->and((new Vat('76700000004'))->toSiren())->toBeNull()
        // Both synthetic bodies pass Luhn. Only leading 000 makes the projection ambiguous.
        ->and((new Siren('001090000'))->toNumericVatCandidate()?->value())->toBe('45001090000')
        ->and((new Vat('45001090000'))->toSiren()?->value())->toBe('001090000')
        ->and((new Siren('000000018'))->toVat('66'))->toBeNull()
        ->and((new Vat('66000000018'))->toSiren())->toBeNull()
        ->and((new Vat('AB000000000'))->toSiren())->toBeNull()
        ->and((new Siren('000000000'))->toNumericVatCandidate())->toBeNull()
        ->and((new Siren('000000000'))->toVat('AB'))->toBeNull()
        ->and(fn () => $siren->toVat('57'))->toThrow(Stdnum\FR\InvalidVatException::class);
    foreach (['F', 'A B', 'ab', '12 ', '１２'] as $key) {
        expect(fn () => $siren->toVat($key))->toThrow(InvalidArgumentException::class);
    }
});

it('limits Bosnian VAT construction to the ordinary leading-four JIB route', function (): void {
    $jib = new Stdnum\BA\Jib('4200000000017');
    expect($jib->toVat()?->value())->toBe('200000000017')
        ->and($jib->toVat()->toJibCandidate()?->value())->toBe($jib->value())
        ->and((new Stdnum\BA\Vat('100000000017'))->toJibCandidate())->toBeNull()
        ->and((new Stdnum\BA\Jib('6100000000017'))->toVat())->toBeNull()
        ->and((new Stdnum\BA\Jib('4100000000017'))->toVat())->toBeNull()
        ->and((new Stdnum\BA\Jib('4000000000000'))->toVat())->toBeNull();
});

it('projects only the German transitional VAT base and retains an explicit discriminator', function (): void {
    $vat = new Stdnum\DE\Vat('135792460');
    $last = new DateTimeImmutable('2024-11-30');
    $id = $vat->toWIdNr($last, '00002');
    expect($id->value())->toBe('DE13579246000002')
        ->and($id->toVatCandidate()?->value())->toBe('135792460')
        ->and($vat->toWIdNr($last)->value())->toBe('DE135792460')
        ->and($vat->toWIdNr(new DateTimeImmutable('2024-12-01')))->toBeNull()
        ->and((new Stdnum\DE\WIdNr('DE123456789-00001'))->toVatCandidate())->toBeNull()
        ->and(fn () => $vat->toWIdNr($last, '0001'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $vat->toWIdNr(new DateTimeImmutable('2024-12-01'), 'A0001'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $vat->toWIdNr($last, '-00002'))->toThrow(InvalidArgumentException::class);
});
