<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

// Independent 1-based inclusive positions from the named national authorities
// and standards in the reference guides. The fixtures are the existing synthetic
// or published specimens. Never print personal substrings on assertion failure.
it('reads registration and control fields including significant zeroes', function (string $selector, array $positions): void {
    $classes = array_column(Registry::all(), 'class', 'id');
    $class = $classes[$selector];
    $sample = IdentifierSamples::all()[$class];
    $identifier = (new IdentifierCodec($class, now: IdentifierSamples::now()))->parse($sample['normalized']);
    $digits = $sample['canonical'];
    foreach ([$identifier, unserialize(serialize($identifier))] as $copy) {
        expect($copy instanceof SemanticExtractor)->toBeTrue($selector);
        foreach ($positions as $method => [$first, $last]) {
            $expected = substr($digits, $first - 1, $last - $first + 1);
            expect(strlen($expected) === $last - $first + 1)->toBeTrue($selector)
                ->and(is_callable([$copy, $method]))->toBeTrue($selector.'.'.$method)
                ->and($copy->{$method}() === $expected)->toBeTrue($selector.'.'.$method);
        }
    }
})->with([
    'ad.nrt' => ['ad.nrt', ['body' => [2, 7]]],
    'az.voen' => ['az.voen', ['checkDigit' => [9, 9]]],
    'cn.uscc' => ['cn.uscc', ['checkCharacter' => [18, 18]]],
    'de.leitweg_id' => ['de.leitweg_id', ['regionOrFederalCode' => [3, 3], 'districtCode' => [4, 5], 'municipalityCode' => [6, 8]]],
    'eu.banknote' => ['eu.banknote', ['checkDigit' => [12, 12]]],
    'eu.oss' => ['eu.oss', ['serialNumber' => [6, 11], 'checkDigit' => [12, 12]]],
    'jp.corporate_number' => ['jp.corporate_number', ['checkDigit' => [1, 1]]],
    'kr.brn' => ['kr.brn', ['prefix' => [1, 3], 'checkDigit' => [10, 10]]],
    'md.idno' => ['md.idno', ['checkDigit' => [13, 13]]],
    'pe.ruc' => ['pe.ruc', ['prefix' => [1, 2], 'checkDigit' => [11, 11]]],
    'rs.pib' => ['rs.pib', ['serialNumber' => [1, 8], 'checkDigit' => [9, 9]]],
    'sk.ico' => ['sk.ico', ['sequenceNumber' => [1, 7], 'checkDigit' => [8, 8]]],
    'vn.mst' => ['vn.mst', ['checkDigit' => [10, 10]]],
    'us.ein' => ['us.ein', ['serialNumber' => [3, 9]]],
]);
