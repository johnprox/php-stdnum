<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

// Independent 1-based inclusive positions from the issuer specifications
// cited in the reference guides. The fixtures are the existing synthetic
// or published specimens. Never print personal substrings on assertion failure.
it('reads global identifier positions including significant zeroes', function (string $selector, array $positions): void {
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
    'global.air_waybill' => ['global.air_waybill', ['checkDigit' => [11, 11]]],
    'global.eic' => ['global.eic', ['localCode' => [4, 15], 'checkCharacter' => [16, 16]]],
    'global.grid' => ['global.grid', ['checkCharacter' => [18, 18]]],
    'global.isin' => ['global.isin', ['checkDigit' => [12, 12]]],
    'global.lei' => ['global.lei', ['entityCode' => [7, 18], 'checkDigits' => [19, 20]]],
    'global.orcid' => ['global.orcid', ['body' => [1, 15], 'checkCharacter' => [16, 16]]],
    'global.sepa_creditor_identifier' => ['global.sepa_creditor_identifier', ['checkDigits' => [3, 4]]],
    'global.sscc' => ['global.sscc', ['checkDigit' => [18, 18]]],
]);
