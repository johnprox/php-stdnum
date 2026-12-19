<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CA\Sin;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Detection\Scope;
use Stdnum\GenericInvalidReason;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Integration\IdentifierPresenter;
use Stdnum\Integration\InputTypeException;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Reality\VatRealityRouting;
use Stdnum\US\Ein;
use Stdnum\US\Ssn;
use Stdnum\Verification\ExistenceVerifiable;

beforeEach(function (): void {
    expect(class_exists(Sin::class))->toBeTrue();
});

it('preserves a constructed leading-zero SIN in codec presentation and scalar JSON', function (): void {
    // Eight body digits 00000001 have transformed sum2 and final control8.
    $codec = new IdentifierCodec('ca.sin');
    $object = $codec->parse(" \t000-000-018\r\n");
    $presenter = new IdentifierPresenter();
    expect($object)->toBeInstanceOf(Sin::class)
        ->and($object->compact())->toBe('000000018')
        ->and($presenter->present($object, 'masked'))->toBe('0*******8')
        ->and($presenter->present($object, 'canonical'))->toBe('000000018')
        ->and($presenter->present($object, 'raw'))->toBe('000000018')
        ->and($presenter->present($object, 'separated'))->toBe('000-000-018')
        ->and($codec->parse($presenter->present($object, 'separated'))->compact())->toBe('000000018')
        ->and(json_encode($object, JSON_THROW_ON_ERROR))->toBe('"000000018"')
        ->and((string) $object)->toBe('000000018')
        ->and($presenter->nullable(null))->toBeNull()
        ->and($presenter->metadata($object, ['type', 'iso', 'kinds']))->toBe([
            'type' => 'ca.sin', 'iso' => 'CA', 'kinds' => ['person', 'tax'],
        ]);
});

it('keeps SIN objects distinct from checksum-colliding US and Canadian types', function (): void {
    $codec = new IdentifierCodec('ca.sin');
    $sin = Sin::parse('123456782');
    foreach ([Ein::parse('123456782'), Ssn::parse('123456782'), new Stdnum\CA\TrustAccountNumber('T01234567')] as $wrong) {
        expect(fn () => $codec->parse($wrong))->toThrow(InputTypeException::class);
    }
    foreach (['us.ein', 'us.ssn', 'ca.trust_account_number'] as $other) {
        expect(fn () => (new IdentifierCodec($other))->parse($sin))->toThrow(InputTypeException::class);
    }
    expect($codec->parse($sin))->toBeInstanceOf(Sin::class)
        ->and($codec->check('000000000'))->toBe(GenericInvalidReason::InvalidComponent)
        ->and($codec->check('123456783'))->toBe(GenericInvalidReason::InvalidChecksum)
        ->and($codec->check('123-456 782'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and($codec->check('12345678'))->toBe(GenericInvalidReason::InvalidLength)
        ->and(Registry::resolve('ca.sin')['class'])->toBe(Sin::class);
});

it('allows additive nine-digit detection collisions without identity or status evidence', function (): void {
    $input = '123456782';
    $all = Stdnum\Stdnum::detect($input, Scope::kind(Kind::Tax))->all();
    $classes = array_map(static fn ($candidate): string => $candidate->id, $all);
    foreach ([Sin::class, Ein::class, Ssn::class] as $class) {
        expect($classes)->toContain($class);
    }
    $canadian = Stdnum\Stdnum::detect($input, Scope::country(Iso::CA))->all();
    expect($canadian)->toHaveCount(3)
        ->and($canadian[0]->id)->toBe(Sin::class)
        ->and($canadian[0]->corroborations)->toBe([Corroboration::Checksum])
        ->and($canadian[0]->parsed->compact())->toBe($input)
        ->and($canadian[1]->id)->toBe(Stdnum\CA\BusinessNumber::class)
        ->and($canadian[1]->corroborations)->toBe([])
        ->and($canadian[1]->parsed->compact())->toBe($input)
        ->and($canadian[2]->id)->toBe(Stdnum\CA\Qst::class)
        ->and($canadian[2]->corroborations)->toBe([])
        ->and($canadian[2]->parsed->compact())->toBe($input);
});

it('reads only the SIN series marker without demographic expiry or existence APIs', function (): void {
    foreach (['000000018', '800000002', '900000001'] as $value) {
        $object = new Sin($value);
        expect($object)->toBeInstanceOf(SemanticExtractor::class)
            ->and($object->usesTemporarySeries())->toBe($value[0] === '9')
            ->and($object)->not->toBeInstanceOf(NationalVatNumber::class)
            ->and($object)->not->toBeInstanceOf(ExistenceVerifiable::class)
            ->and(VatRealityRouting::viesEligible(Sin::class))->toBeFalse();
        foreach (['getBirthDate', 'getGender', 'getAge', 'getProvince', 'getRegion', 'getNationality', 'getCitizenship', 'getExpiryDate', 'isTemporary', 'isIssued', 'isWorkAuthorized'] as $method) {
            expect(method_exists($object, $method))->toBeFalse();
        }
    }
});
