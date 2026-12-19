<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Detection\Scope;
use Stdnum\GenericInvalidReason;
use Stdnum\GH\InvalidOrganisationalTinException;
use Stdnum\GH\OrganisationalTin;
use Stdnum\InputRejection;
use Stdnum\Iso;
use Stdnum\Stdnum;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Contract\CharacterLocales;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('applies the source-qualified OrganisationalTin representations and boundaries', function (): void {
    expect(class_exists(OrganisationalTin::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/gh-organisational-tin.json');
    expect($rows)->toHaveCount(85);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(OrganisationalTin::check($row['input']))->toBe($reason)
            ->and(OrganisationalTin::isValid($row['input']))->toBe($row['valid']);
    }
    expect(OrganisationalTin::corroboration())->toBe([])
        ->and(method_exists(OrganisationalTin::class, 'fake'))->toBeTrue();
});

it('preserves canonical OrganisationalTin text and redacts diagnostics', function (): void {
    expect(class_exists(OrganisationalTin::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(OrganisationalTin::class, 'V0200000000', 'v0200000000', 'P0000000000', GenericInvalidReason::InvalidComponent)))->toBeNull();
    $properties = array_values((array) OrganisationalTin::parse('v0200000000'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('enforces the organisational TIN alphabet before length and series in every available locale', function (): void {
    // Ghana's jurisdiction sheet §II, synthetic V02 suffixes with eleven input bytes.
    CharacterLocales::exercise(static function (): void {
        $tin = OrganisationalTin::parse('v020000000a');
        expect($tin->compact())->toBe('V020000000A')
            ->and($tin->seriesCode())->toBe('V')
            ->and(json_encode($tin, JSON_THROW_ON_ERROR))->toBe('"V020000000A"')
            ->and(unserialize(serialize($tin))->compact())->toBe('V020000000A')
            ->and(Stdnum::detect('v020000000a', Scope::country(Iso::GH))->best()?->id)->toBe(OrganisationalTin::class)
            ->and(OrganisationalTin::check(''))->toBe(GenericInvalidReason::InvalidFormat)
            ->and(OrganisationalTin::check('P0'))->toBe(GenericInvalidReason::InvalidLength)
            ->and(OrganisationalTin::check('P0000000000'))->toBe(GenericInvalidReason::InvalidComponent)
            ->and(OrganisationalTin::check(str_repeat("\xE9", 129)))->toBe(InputRejection::TooLarge);

        foreach (["V02000000\xC3\xAA", "V020000000\xE9"] as $malformed) {
            $wire = str_replace($tin->compact(), $malformed, serialize($tin));
            expect($wire)->not->toBe(serialize($tin))
                ->and(OrganisationalTin::check($malformed))->toBe(GenericInvalidReason::InvalidFormat)
                ->and(OrganisationalTin::tryParse($malformed))->toBeNull()
                ->and(Stdnum::detect($malformed, Scope::country(Iso::GH))->isEmpty())->toBeTrue()
                ->and(fn () => unserialize($wire))->toThrow(InvalidOrganisationalTinException::class);
        }
        expect(OrganisationalTin::check("P\xE9"))->toBe(GenericInvalidReason::InvalidFormat);
    });
});
