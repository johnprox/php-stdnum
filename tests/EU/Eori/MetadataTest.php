<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Fakeable;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Detection\CandidateList;
use Stdnum\Detection\Scope;
use Stdnum\EU\Eori;
use Stdnum\EU\Vat as EuVat;
use Stdnum\GenericInvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Region;
use Stdnum\Registry\Registry;
use Stdnum\Stdnum;
use Stdnum\Verification\ExistenceVerifiable;

it('registers EORI as customs identification without asserting a holder or tax classification', function (): void {
    expect(class_exists(Eori::class))->toBeTrue();
    $entry = Registry::resolve('eu.eori');
    expect($entry)->toBe([
        'class' => Eori::class,
        'iso' => 'EU',
        'kind' => 'customs',
        'name' => 'Economic Operators Registration and Identification number',
        'localName' => null,
        'abbreviation' => 'EORI',
        'id' => 'eu.eori',
    ])->and(Registry::resolve(Eori::class))->toBe($entry)
        ->and(Registry::resolve('EU.EORI'))->toBe($entry)
        ->and(Registry::kindsOf($entry))->toBe(['customs'])
        ->and(array_column(Registry::byKind(Kind::Customs), 'id'))->toBe(['eu.eori'])
        ->and(array_column(Scope::of(Kind::Customs, Region::EU)->resolve(), 'id'))->toBe(['eu.eori'])
        ->and(is_a(Eori::class, Fakeable::class, true))->toBeTrue()
        ->and(is_a(Eori::class, NationalVatNumber::class, true))->toBeFalse()
        ->and(is_a(Eori::class, SemanticExtractor::class, true))->toBeTrue()
        ->and(is_a(Eori::class, ExistenceVerifiable::class, true))->toBeFalse()
        ->and(Eori::corroboration())->toBe([]);
    foreach (Kind::cases() as $kind) {
        expect(in_array('eu.eori', array_column(Scope::kind($kind)->resolve(), 'id'), true))->toBe($kind === Kind::Customs);
    }
});

it('uses the existing EU jurisdiction scopes rather than guessing a jurisdiction from input characters', function (): void {
    expect(class_exists(Eori::class))->toBeTrue();
    foreach (Iso::cases() as $iso) {
        expect(in_array('eu.eori', array_column(Scope::country($iso)->resolve(), 'id'), true))->toBe($iso === Iso::EU);
    }
    foreach (Region::cases() as $region) {
        expect(in_array('eu.eori', array_column(Scope::region($region)->resolve(), 'id'), true))->toBe($region === Region::EU);
    }
    expect(array_column(Scope::global()->resolve(), 'id'))->not->toContain('eu.eori');
    foreach (['GB123456789000', 'XI123456789000', 'RO19', 'PT123456789'] as $input) {
        $candidate = Stdnum::detect($input, Scope::kind(Kind::Customs))->best();
        expect($candidate?->id)->toBe(Eori::class)->and($candidate?->iso)->toBe(Iso::EU)
            ->and($candidate?->confidence())->toBe(0)->and($candidate?->corroborations)->toBe([])
            ->and($candidate?->kind)->toBe(Kind::Customs)->and($candidate?->kinds)->toBe([Kind::Customs])
            ->and($candidate?->matchedFacet)->toBe(Kind::Customs)->and($candidate?->scheme())->toBeNull()
            ->and($candidate?->parsed->compact())->toBe($input);
    }
});

it('retains VAT and Romanian fiscal collisions without borrowing their evidence for EORI', function (): void {
    expect(class_exists(Eori::class))->toBeTrue();
    // Synthetic CUI19 and the known independently constructed Portuguese NIF.
    foreach (['RO19' => \Stdnum\RO\Vat::class, 'PT123456789' => \Stdnum\PT\Vat::class] as $input => $national) {
        $list = Stdnum::detect($input, Scope::everything());
        $eori = array_values(array_filter($list->all(), static fn ($candidate): bool => $candidate->id === Eori::class));
        expect($eori)->toHaveCount(1)->and($eori[0]->confidence())->toBe(0)
            ->and($eori[0]->corroborations)->toBe([])->and($eori[0]->broadScan)->toBeTrue();
        // Existing dispatcher collapse retains its national delegate in broad scopes.
        $vat = array_values(array_filter($list->all(), static fn ($candidate): bool => $candidate->id === $national));
        expect($vat)->toHaveCount(1)->and($vat[0]->confidence())->toBe(1)
            ->and(array_search($national, array_column($list->all(), 'id'), true))
            ->toBeLessThan(array_search(Eori::class, array_column($list->all(), 'id'), true));
    }
    // SK is also an eligible Europa serial prefix. Its printing-works table ranks above the lexical tax matches.
    $list = Stdnum::detect('SK1122334455', Scope::country(Iso::EU));
    expect(array_column($list->all(), 'id'))->toBe([\Stdnum\EU\Banknote::class, Eori::class, EuVat::class])
        ->and($list->best()?->id)->toBe(\Stdnum\EU\Banknote::class);
    $taxMatches = new CandidateList(array_slice($list->all(), 1));
    expect($taxMatches->isAmbiguous())->toBeTrue()->and($taxMatches->best())->toBeNull();
    expect(Stdnum::detect('RO9000123456789', Scope::kind(Kind::Customs))->best()?->id)->toBe(Eori::class);
});

it('separates the EU issuing prefix from both extremes of the national EORI field', function (): void {
    // Annex 12-01 and R0928. Synthetic transport fields, without a national allocation claim.
    foreach (['0', '0a234567890123Z'] as $body) {
        $number = Eori::tryParse('ro'.$body);
        expect($number?->getJurisdictionCode())->toBe('RO')
            ->and($number?->getNationalIdentifier())->toBe($body)
            ->and(Eori::check('CH'.$body))->toBe(GenericInvalidReason::InvalidComponent);
    }

    expect(Eori::check('RO'))->toBe(GenericInvalidReason::InvalidLength)
        ->and(Eori::check('RO0a234567890123Z4'))->toBe(GenericInvalidReason::InvalidLength);
});
