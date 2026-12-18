<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesBirthDateCandidates;
use Stdnum\Contract\EncodesSex;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\Semantic\CivilAge;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Semantic\RequirementFailure;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

it('offers each personal route directly and compares its result after restoration', function (): void {
    // All supported layouts, including those with no generator. A capability
    // describes the type. The sample itself may lack a decisive reading.
    $sex = [
        'ar.dni', 'ba.jmbg', 'be.bis', 'be.rrn', 'bg.egn', 'cn.ric', 'cz.rc', 'dk.cpr',
        'ee.isikukood', 'fi.hetu', 'fr.nir', 'it.codice_fiscale', 'kr.rrn',
        'lk.nic', 'lt.asmens_kodas', 'me.jmbg', 'mk.jmbg', 'mx.curp',
        'pk.cnic', 'pl.pesel', 'ro.cnp', 'rs.jmbg', 'se.personnummer',
        'se.samordningsnummer', 'si.emso', 'sk.rc', 'tw.natid', 'tw.ui', 'za.idnr',
    ];
    $date = [
        'be.bis', 'be.rrn', 'bg.egn', 'cn.ric', 'cz.rc', 'dk.cpr', 'ee.isikukood',
        'fi.hetu', 'hu.adoazonosito', 'kr.rrn', 'lt.asmens_kodas',
        'lv.personas_kods', 'mx.curp', 'pl.pesel', 'ro.cnp', 'sk.rc', 'tw.tax_code',
    ];
    $samples = IdentifierSamples::all();
    $day = IdentifierSamples::now();
    $seen = [];
    foreach (Registry::all() as ['class' => $class, 'id' => $selector]) {
        $seen[] = $selector;
        expect(is_a($class, EncodesSex::class, true))->toBe(in_array($selector, $sex, true), $selector)
            ->and(is_a($class, EncodesBirthDate::class, true))->toBe(in_array($selector, $date, true), $selector)
            ->and(is_a($class, EncodesBirthDateCandidates::class, true))->toBe(in_array($selector, ['be.bis', 'be.rrn'], true), $selector);
        if (! in_array($selector, $sex, true) && ! in_array($selector, $date, true)) {
            continue;
        }
        $id = (new IdentifierCodec($class, now: $day))->parse($samples[$class]['normalized']);
        foreach ([$id, unserialize(serialize($id))] as $copy) {
            if ($copy instanceof EncodesSex) {
                foreach (EncodedSex::cases() as $expected) {
                    $actual = $copy->encodedSex();
                    $policy = new PersonalRequirements($day, sex: $expected);
                    $result = $actual === null ? RequirementFailure::Unavailable : ($actual === $expected ? null : RequirementFailure::Mismatch);
                    expect($policy->failure($copy))->toBe($result, $selector);
                }
            }
            if ($copy instanceof EncodesBirthDate) {
                $birth = $copy->encodedBirthDate();
                if ($birth === null) {
                    expect(CivilAge::years($copy, $day))->toBeNull($selector);
                } else {
                    $age = $birth->diff($day)->y;
                    $policy = new PersonalRequirements($day, birthDate: $birth, minAge: $age, maxAge: $age);
                    expect($policy->failure($copy))->toBeNull($selector);
                }
            }
        }
    }
    expect(array_diff($sex, $seen))->toBe([])->and(array_diff($date, $seen))->toBe([]);
});
