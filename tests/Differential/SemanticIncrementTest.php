<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Tests\Differential\SemanticIncrement;

it('admits only additive field methods, interfaces and trailing optional generator arguments', function (): void {
    $old = ['fake' => [17, 'static', false, [['seed', '?int', null, true, false, false, []]]], 'parse' => [17, 'self', false, []]];
    $new = $old + ['encodedBirthDate' => [1, 'DateTimeImmutable', false, []]];
    $new['fake'][3][] = ['minAge', '?int', null, true, false, false, []];
    $check = static fn (array $candidate): bool => SemanticIncrement::preserved($old, [SemanticExtractor::class], $candidate, [SemanticExtractor::class, EncodesBirthDate::class]);
    expect($check($new))->toBeTrue()
        ->and(SemanticIncrement::preserved($old, [SemanticExtractor::class], $new, []))->toBeFalse()
        ->and(SemanticIncrement::preserved($old, [], $new, ['Foreign']))->toBeFalse()
        ->and($check($new + ['replace' => [1, 'void', false, []]]))->toBeFalse();
    foreach ([[0, 0, 'renamed'], [1, 3, false], [1, 2, 1], [1, 5, true], [1, 4, true]] as [$index, $key, $value]) {
        $changed = $new;
        $changed['fake'][3][$index][$key] = $value;
        expect($check($changed))->toBeFalse();
    }
    $new['parse'][3] = $new['fake'][3];
    expect($check($new))->toBeFalse();
});

it('rejects a stale generated options row even if it matches the baseline', function (): void {
    $old = ['rows' => [[
        'class' => 'Example', 'fakeable' => true, 'options' => [],
        'rng' => ['local_draws' => []], 'clock' => ['policy' => 'CIVIL_DATE'],
    ]]];
    $new = $old;
    $new['rows'][0]['options'][] = ['name' => 'minAge', 'type' => '?int', 'optional' => true];
    $catalog = ['methods' => ['Example' => ['fake' => [17, 'static', false, [['minAge', '?int', null, true, false, false, []]]]]]];
    expect(SemanticIncrement::metadata($old, $new, $catalog))->toBeTrue()
        ->and(SemanticIncrement::metadata($old, $old, $catalog))->toBeFalse();
    $new['rows'][0]['options'][0]['type'] = '?string';
    expect(SemanticIncrement::metadata($old, $new, $catalog))->toBeFalse();
});
