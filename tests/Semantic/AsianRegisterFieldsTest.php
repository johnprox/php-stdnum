<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\SG\Fin;
use Stdnum\SG\Nric;
use Stdnum\TH\Pin;

// Singapore's jurisdiction sheet, NRIC/FIN section. The final letter is opaque.
it('reads each Singaporean series without attributing a birth year', function (string $class, string $series): void {
    $id = $class::parse(strtolower($series).'0004567z');
    expect($id->getSeriesCode())->toBe($series)
        ->and($id->getSerialNumber())->toBe('0004567')
        ->and($id->compact())->toBe($series.'0004567Z')
        ->and($class::tryParse('A0004567Z'))->toBeNull();
})->with([[Nric::class, 'S'], [Nric::class, 'T'], [Fin::class, 'F'], [Fin::class, 'G'], [Fin::class, 'M']]);

// Bureau of Registration Administration, population number diagram, slide 4.
it('preserves the Thai register office and category including leading zeroes', function (string $text, string $category, string $office): void {
    $id = Pin::parse($text);
    expect($id->getCategoryCode())->toBe($category)
        ->and($id->getRegistryOfficeCode())->toBe($office)
        ->and(unserialize(serialize($id))->getRegistryOfficeCode())->toBe($office);
})->with([['0-0034-56000-12-9', '0', '0034'], ['8 1234 00000 10 5', '8', '1234']]);
