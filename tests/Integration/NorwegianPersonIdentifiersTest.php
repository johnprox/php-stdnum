<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Detection\Scope;
use Stdnum\GenericInvalidReason;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Integration\IdentifierPresenter;
use Stdnum\Integration\InputTypeException;
use Stdnum\Iso;
use Stdnum\NO\DNummer;
use Stdnum\NO\Fodselsnummer;
use Stdnum\NO\PersonalChecksumPolicy;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Reality\VatRealityRouting;
use Stdnum\Verification\ExistenceVerifiable;

it('keeps Norwegian personal identifiers distinct in selected codecs', function (): void {
    expect(class_exists(Fodselsnummer::class))->toBeTrue()
        ->and(class_exists(DNummer::class))->toBeTrue();
    // Independently constructed from the issuer's two weighted equations.
    $fnr = new Fodselsnummer('01010000110');
    $dnr = new DNummer('41010000023');
    foreach ([['no.fodselsnummer', Fodselsnummer::class, $fnr, $dnr], ['no.d_nummer', DNummer::class, $dnr, $fnr]] as [$id, $class, $matching, $other]) {
        $codec = new IdentifierCodec($id);
        expect($codec->parse($matching))->toBeInstanceOf($class)
            ->and(fn () => $codec->parse($other))->toThrow(InputTypeException::class)
            ->and($codec->check($other->compact()))->toBe(GenericInvalidReason::InvalidComponent)
            ->and(Registry::resolve($id)['class'])->toBe($class);
    }
});

it('preserves all eleven Norwegian personal digits with explicit masks and canonical output', function (): void {
    expect(class_exists(Fodselsnummer::class))->toBeTrue()
        ->and(class_exists(DNummer::class))->toBeTrue();
    $presenter = new IdentifierPresenter();
    foreach ([['no.fodselsnummer', '01010000110', '0*********0'], ['no.d_nummer', '41010000023', '4*********3']] as [$id, $canonical, $masked]) {
        $codec = new IdentifierCodec($id);
        $object = $codec->parse($canonical);
        expect($object->value())->toBe($canonical)->and($object->compact())->toBe($canonical)
            ->and($presenter->present($object, 'masked'))->toBe($masked)
            ->and($presenter->present($object, 'canonical'))->toBe($canonical)
            ->and($presenter->present($object, 'raw'))->toBe($canonical)
            ->and(json_encode($object, JSON_THROW_ON_ERROR))->toBe('"'.$canonical.'"')
            ->and($codec->parse($presenter->present($object, 'raw'))->compact())->toBe($canonical)
            ->and($presenter->metadata($object, ['type', 'iso']))->toBe(['type' => $id, 'iso' => 'NO']);
        expect(fn () => $presenter->present($object, 'separated'))->toThrow(InvalidArgumentException::class);
        foreach (['getBirthDate', 'getGender', 'getBirthCentury', 'getAge', 'birthDate', 'gender', 'birthCentury', 'age', 'isResident', 'getCitizenship', 'isIssued'] as $method) {
            expect(method_exists($object, $method))->toBeFalse();
        }
        expect($object)->toBeInstanceOf(SemanticExtractor::class)
            ->and($object->getDateCode())->toHaveLength(6)
            ->and($presenter->nullable(null))->toBeNull();
    }
});

it('uses a stable structural union and an explicit legacy policy through Norwegian codecs', function (): void {
    expect(class_exists(Fodselsnummer::class))->toBeTrue()
        ->and(class_exists(DNummer::class))->toBeTrue();
    // First is an issuer 2032 worked illustration; second independently uses
    // S1=20,k1=3,S2=32,k2=1. Neither is asserted allocated in any year.
    foreach ([['no.fodselsnummer', '30108299939'], ['no.d_nummer', '41010000031']] as [$id, $expanded]) {
        $structural = new IdentifierCodec($id);
        $legacy = new IdentifierCodec($id, options: ['checksumPolicy' => PersonalChecksumPolicy::Legacy]);
        foreach (['1900-01-01', '2026-11-08', '2032-01-01', '2100-01-01'] as $now) {
            expect((new IdentifierCodec($id, now: new DateTimeImmutable($now)))->parse($expanded)->compact())->toBe($expanded);
        }
        expect($structural->check($expanded))->toBeNull()
            ->and($legacy->check($expanded))->toBe(GenericInvalidReason::InvalidChecksum)
            ->and(fn () => $legacy->parse($structural->parse($expanded)))->toThrow(Stdnum\InvalidNumberException::class);
    }
});

it('detects Norwegian personal checksum evidence without demographic or existence capabilities', function (): void {
    expect(class_exists(Fodselsnummer::class))->toBeTrue()
        ->and(class_exists(DNummer::class))->toBeTrue();
    foreach ([[Fodselsnummer::class, '01010000110'], [DNummer::class, '41010000023']] as [$class, $value]) {
        $all = Stdnum\Stdnum::detect($value, Scope::country(Iso::NO))->all();
        $matches = array_values(array_filter($all, static fn ($candidate): bool => $candidate->id === $class));
        expect($matches)->toHaveCount(1)
            ->and($matches[0]->corroborations)->toBe([Corroboration::Checksum])
            ->and($matches[0]->parsed->compact())->toBe($value)
            ->and(is_a($class, NationalVatNumber::class, true))->toBeFalse()
            ->and(is_a($class, ExistenceVerifiable::class, true))->toBeFalse()
            ->and(VatRealityRouting::viesEligible($class))->toBeFalse();
    }
});
