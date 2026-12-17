<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Semantic\RequirementFailure;
use Stdnum\TW\Natid;
use Stdnum\TW\Ui;

// Ministry of the Interior implementation plan p. 3, tables 1–3.
// Synthetic fields vary independently. Position ten is deliberately opaque.
it('reads the Taiwanese regional, sex and sequence fields in their own layouts', function (
    string $class,
    string $text,
    EncodedSex $sex,
    ?string $category,
    string $serial,
): void {
    $id = $class::parse($text);
    $day = new DateTimeImmutable('2026-03-01');
    expect($id->getRegionCode())->toBe($text[0])
        ->and($id->getSex())->toBe($sex)
        ->and($id->getCategoryCode())->toBe($category)
        ->and($id->getSerialNumber())->toBe($serial)
        ->and($id->value())->toBe($text)
        ->and((new PersonalRequirements($day, sex: $sex))->failure($id))->toBeNull()
        ->and((new PersonalRequirements($day, minAge: 0))->failure($id))->toBe(RequirementFailure::Unavailable)
        ->and(unserialize(serialize($id))->getSex())->toBe($sex)
        ->and($class::tryParse(substr($text, 1)))->toBeNull();
})->with([
    [Natid::class, 'P180000012', EncodedSex::Male, '8', '000001'],
    [Natid::class, 'C200100024', EncodedSex::Female, '0', '010002'],
    [Ui::class, 'ZA00000012', EncodedSex::Male, null, '0000001'],
    [Ui::class, 'VB00000450', EncodedSex::Female, null, '0000045'],
    [Ui::class, 'RC90000031', EncodedSex::Male, null, '9000003'],
    [Ui::class, 'AD00000016', EncodedSex::Female, null, '0000001'], // NIA leaflet
    [Ui::class, 'T880123456', EncodedSex::Male, '8', '012345'],
    [Ui::class, 'A900000016', EncodedSex::Female, '0', '000001'], // NIA leaflet
]);
