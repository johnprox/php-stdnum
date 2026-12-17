<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Detection\Scope;
use Stdnum\Global\Doi;
use Stdnum\Global\Gln;
use Stdnum\Global\Gtin13;
use Stdnum\Global\Imsi;
use Stdnum\Global\Sscc;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Region;
use Stdnum\Registry\Registry;
use Stdnum\Scheme;
use Stdnum\Stdnum;
use Stdnum\Verification\ExistenceVerifiable;

it('adds two independent GS1 object keys to the existing global registry without adding holder facets', function (): void {
    expect(class_exists(Gln::class))->toBeTrue()->and(class_exists(Sscc::class))->toBeTrue();
    expect(array_column(Registry::byKind(Kind::Object), 'id'))->toBe(['de.leitweg_id', 'es.cups', 'es.referencia_catastral', 'eu.banknote', 'eu.ecnumber', 'global.bitcoin', 'global.cas_rn', 'global.doi', 'global.eic', 'global.eid', 'global.eui48', 'global.gln', 'global.grid', 'global.iccid', 'global.imei', 'global.imeisv', 'global.imo', 'global.imsi', 'global.iso6346', 'global.meid', 'global.sscc', 'global.vin'])
        ->and(array_column(Kind::cases(), 'value'))->toBe([
            'person', 'company', 'tax', 'vat', 'bank', 'security', 'product', 'recording', 'musical_work', 'public_identity', 'audiovisual_work', 'object', 'customs', 'document', 'postal_routing', 'economic_activity',
        ]);
    foreach (['global.gln' => [Gln::class, 'GLN'], 'global.sscc' => [Sscc::class, 'SSCC']] as $id => [$class, $abbreviation]) {
        $entry = Registry::resolve($id);
        expect($entry['class'])->toBe($class)->and($entry['iso'])->toBeNull()->and($entry['scheme'])->toBe('global')
            ->and(Registry::kindsOf($entry))->toBe(['object'])->and($entry['abbreviation'])->toBe($abbreviation)
            ->and(Registry::resolve(strtoupper($id)))->toBe($entry)->and(Registry::resolve($class))->toBe($entry)
            ->and(Registry::idFor($class))->toBe($id)
            ->and(is_a($class, Fakeable::class, true))->toBeTrue()
            ->and(is_a($class, NationalVatNumber::class, true))->toBeFalse()
            ->and(is_a($class, ExistenceVerifiable::class, true))->toBeFalse()
            ->and(is_a($class, SemanticExtractor::class, true))->toBe($id === 'global.sscc')
            ->and($class::corroboration())->toBe([Corroboration::Checksum]);
        foreach (Iso::cases() as $iso) {
            expect(array_column(Scope::country($iso)->resolve(), 'id'))->not->toContain($id);
        }
        foreach (Region::cases() as $region) {
            expect(array_column(Scope::region($region)->resolve(), 'id'))->not->toContain($id);
        }
        foreach (Kind::cases() as $kind) {
            expect(in_array($id, array_column(Scope::kind($kind)->resolve(), 'id'), true))->toBe($kind === Kind::Object);
        }
    }
});

it('reports GLN and GTIN13 as an equal evidence ambiguity without preferring their shared arithmetic', function (): void {
    expect(class_exists(Gln::class))->toBeTrue();
    // GLN illustration, GS1 General Specifications26.0 section1.4.2/page70.
    $raw = '9521234500018';
    foreach ([Scope::global(), Scope::everything()] as $scope) {
        $list = Stdnum::detect($raw, $scope);
        $globals = array_values(array_filter($list->all(), static fn ($candidate): bool => $candidate->scheme() === Scheme::Global));
        expect(array_column($globals, 'id'))->toBe([Gln::class, Gtin13::class, Imsi::class])
            ->and($list->isAmbiguous())->toBeTrue()->and($list->best())->toBeNull();
        foreach ($globals as $candidate) {
            expect($candidate->iso)->toBeNull()->and($candidate->confidence())->toBe($candidate->id === Imsi::class ? 0 : 1)
                ->and($candidate->corroborations)->toBe($candidate->id === Imsi::class ? [] : [Corroboration::Checksum])
                ->and($candidate->parsed::class)->toBe($candidate->id)->and($candidate->parsed->compact())->toBe($raw)
                ->and($candidate->matchedFacet)->toBeNull()->and($candidate->broadScan)->toBe($scope->isEverything());
        }
        expect($globals[0]->kind)->toBe(Kind::Object)->and($globals[0]->kinds)->toBe([Kind::Object])
            ->and($globals[1]->kind)->toBe(Kind::Product)->and($globals[1]->kinds)->toBe([Kind::Product])
            ->and($globals[2]->kind)->toBe(Kind::Object)->and($globals[2]->kinds)->toBe([Kind::Object]);
    }
    foreach ([[Kind::Object, [Gln::class, Imsi::class]], [Kind::Product, [Gtin13::class]]] as [$kind, $ids]) {
        $list = Stdnum::detect($raw, Scope::kind($kind));
        expect(array_column($list->all(), 'id'))->toBe($ids)->and($list->isAmbiguous())->toBeFalse()
            ->and($list->best()->id)->toBe($ids[0])->and($list->all()[0]->matchedFacet)->toBe($kind);
    }
});

it('retains the complete SSCC with extension zero as one global object candidate', function (): void {
    expect(class_exists(Sscc::class))->toBeTrue();
    // Synthetic whole-code weighted sum0; no licence, assignment or logistics-unit existence claim.
    $raw = '000000000000000000';
    foreach ([
        [Scope::global(), [\Stdnum\Global\PaymentCardPan::class, Sscc::class]],
        [Scope::kind(Kind::Object), [Sscc::class]],
        [Scope::everything(), [\Stdnum\CN\Uscc::class, \Stdnum\Global\PaymentCardPan::class, Sscc::class, \Stdnum\MX\Clabe::class, \Stdnum\BO\Ci::class, \Stdnum\CR\Cpj::class, \Stdnum\NG\Rc::class, \Stdnum\NZ\BankAccount::class, \Stdnum\SM\Coe::class]],
    ] as [$scope, $expected]) {
        $list = Stdnum::detect($raw, $scope);
        expect(array_column($list->all(), 'id'))->toBe($expected)
            ->and($list->best()?->id)->toBe(count($expected) === 1 ? Sscc::class : null)
            ->and($list->isAmbiguous())->toBe(count($expected) > 1);
        $sscc = array_values(array_filter($list->all(), static fn ($candidate): bool => $candidate->id === Sscc::class))[0];
        expect($sscc->confidence())->toBe(1)->and($sscc->parsed->compact())->toBe($raw)
            ->and($sscc->scheme())->toBe(Scheme::Global)->and($sscc->kinds)->toBe([Kind::Object]);
    }
    expect(Stdnum::detect($raw, Scope::kind(Kind::Product))->isEmpty())->toBeTrue();
});

it('preserves DOI candidate payloads and the earlier Czech Slovak collision ordering', function (): void {
    expect(class_exists(Gln::class))->toBeTrue()->and(class_exists(Sscc::class))->toBeTrue();
    foreach (['10.1000/182', 'https://doi.org/10.1000/182'] as $input) {
        foreach ([Scope::global(), Scope::kind(Kind::Object), Scope::everything()] as $scope) {
            $list = Stdnum::detect($input, $scope);
            expect(array_column($list->all(), 'id'))->toBe([Doi::class])->and($list->best()->id)->toBe(Doi::class)
                ->and($list->all()[0]->confidence())->toBe(0)->and($list->all()[0]->corroborations)->toBe([])
                ->and($list->all()[0]->parsed->compact())->toBe('10.1000/182')
                ->and($list->all()[0]->scheme())->toBe(Scheme::Global)->and($list->all()[0]->kind)->toBe(Kind::Object)
                ->and($list->all()[0]->kinds)->toBe([Kind::Object]);
        }
    }
    $list = Stdnum::detect('710319/4175', Scope::everything());
    expect(array_column($list->all(), 'id'))->toBe([
        \Stdnum\CZ\Rc::class, \Stdnum\SK\Rc::class, \Stdnum\BG\Vat::class, Doi::class, \Stdnum\SK\Vat::class,
    ])->and(array_map(static fn ($candidate): int => $candidate->confidence(), $list->all()))->toBe([2, 2, 1, 0, 0])
        ->and($list->isAmbiguous())->toBeTrue()->and($list->best())->toBeNull();
});
