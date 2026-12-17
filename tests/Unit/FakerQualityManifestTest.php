<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Fakeable;
use Stdnum\Registry\FakerQualityGenerator;
use Stdnum\Registry\Registry;

it('inventories every actual registered type once for generation quality', function (): void {
    expect(class_exists(FakerQualityGenerator::class))->toBeTrue();
    $expected = json_decode(file_get_contents(dirname(__DIR__, 2).'/resources/registry/faker-quality.generated.json'), true, flags: JSON_THROW_ON_ERROR);
    try {
        $manifest = (new FakerQualityGenerator())->build();
    } catch (RuntimeException $rejection) {
        $this->fail('The committed Faker quality policy must be accepted: '.$rejection->getMessage());
    }
    expect($manifest === $expected)->toBeTrue('The complete inventory differs from the committed manifest.');
    $ids = array_column($manifest['rows'], 'id');
    expect($manifest['schema_version'])->toBe(1)
        ->and(array_values(array_unique($ids)))->toBe($ids)
        ->and($ids)->toBe(array_column(Registry::all(), 'id'));
});

it('derives generation capabilities and parameter order from all actual classes', function (): void {
    expect(class_exists(FakerQualityGenerator::class))->toBeTrue();
    $rows = (new FakerQualityGenerator())->build()['rows'];
    foreach ($rows as $row) {
        $capable = is_a($row['class'], Fakeable::class, true);
        expect($row['fakeable'])->toBe($capable);
        if ($capable) {
            $parameters = (new ReflectionMethod($row['class'], 'fake'))->getParameters();
            expect(array_column($row['options'], 'name'))->toBe(array_map(fn (ReflectionParameter $p): string => $p->getName(), $parameters))
                ->and($row['missing_generation_reason'])->toBeNull();
        } else {
            expect($row['options'])->toBe([])
                ->and($row['quality_levels'])->toBe([])
                ->and($row['missing_generation_reason'])->toBeString()->not->toBe('');
        }
    }
});

it('distinguishes lexical Canadian construction from formation and controls', function (): void {
    expect(class_exists(FakerQualityGenerator::class))->toBeTrue();
    $rows = array_column((new FakerQualityGenerator())->build()['rows'], null, 'id');
    foreach (['ca.business_number', 'ca.gst_hst', 'ca.itn', 'ca.trust_account_number', 'ca.ttn'] as $id) {
        expect($rows[$id]['quality_levels'])->toBe(['LEXICAL_ONLY'])
            ->and($rows[$id]['formation_rules'])->toBe([])
            ->and($rows[$id]['control_rules'])->toBe([]);
        foreach ($rows[$id]['assignment'] as $guarantee) {
            expect($guarantee)->toBeFalse();
        }
    }
});

it('retains conditional and delegated generation quality rather than inventing a universal control', function (): void {
    expect(class_exists(FakerQualityGenerator::class))->toBeTrue();
    $rows = array_column((new FakerQualityGenerator())->build()['rows'], null, 'id');
    expect($rows['eu.vat']['quality_levels'])->toBe(['DELEGATED'])
        ->and(array_keys($rows['eu.vat']['delegate_profiles']))->toEqualCanonicalizing(array_column(Stdnum\Region::EU->members(), 'value'))
        ->and($rows['eu.vat']['delegate_profiles']['LV']['quality_levels'])->toBe(['SOURCE_CONSTRAINED'])
        ->and($rows['gb.company_number']['quality_levels'])->toBe(['LEXICAL_ONLY'])
        ->and($rows['cz.rc']['control_applicability'])->toBe('CONDITIONAL')
        ->and($rows['sk.rc']['control_applicability'])->toBe('CONDITIONAL')
        ->and($rows['lv.personas_kods']['control_applicability'])->toBe('NONE');
});

it('reproduces the committed generation quality artifact deterministically', function (): void {
    expect(class_exists(FakerQualityGenerator::class))->toBeTrue();
    $generator = new FakerQualityGenerator();
    $path = dirname(__DIR__, 2).'/resources/registry/faker-quality.generated.json';
    expect(is_file($path))->toBeTrue()
        ->and(file_get_contents($path) === $generator->render())->toBeTrue('Generated inventory differs from committed bytes.')
        ->and($generator->render() === $generator->render())->toBeTrue('Repeated inventory rendering differs.');
});

it('qualifies ISSN construction by its control without inventing an allocation constraint', function (): void {
    $rows = array_column((new FakerQualityGenerator())->build()['rows'], null, 'id');
    expect(array_key_exists('global.issn', $rows))->toBeTrue();
    $row = $rows['global.issn'];
    expect($row['quality_levels'])->toBe(['CONTROL_CONSTRAINED'])
        ->and($row['formation_rules'])->toBe([])
        ->and($row['control_rules'])->toHaveCount(1)
        ->and($row['control_rules'][0]['evidence_grade'])->toBe('SOURCED')
        ->and($row['control_applicability'])->toBe('ALL')
        ->and($row['clock']['policy'])->toBe('IGNORED')
        ->and($row['rng']['local_draws'])->toBe('7')
        ->and(array_column($row['options'], 'name'))->toBe(['seed', 'now']);
    foreach ($row['assignment'] as $guarantee) {
        expect($guarantee)->toBeFalse();
    }
});

it('distinguishes optional civil dates from a mandatory day draw', function (): void {
    try {
        $rows = array_column((new FakerQualityGenerator())->build()['rows'], null, 'id');
    } catch (RuntimeException $error) {
        $this->fail($error->getMessage());
    }
    foreach (['cn.ric', 'ee.isikukood'] as $id) {
        expect($rows[$id]['clock']['policy'])->toBe('CIVIL_DATE')
            ->and(array_column($rows[$id]['options'], 'name'))->toBe(['seed', 'now', 'birthDate', 'sex', 'minAge', 'maxAge']);
    }
    expect($rows['za.idnr']['clock'])->toBe([
        'policy' => 'CIVIL_DATE_DRAW',
        'details' => 'The written reference day bounds the generated date. Omitted now uses the current UTC day.',
    ])->and(array_column($rows['za.idnr']['options'], 'name'))->toBe(['seed', 'now', 'sex']);
});
