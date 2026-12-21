<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\EncodesSex;
use Stdnum\Tests\Differential\SemanticIncrement;

it('distinguishes explicit semantic additions from automatic getters and imperative methods', function (): void {
    $addition = static fn (string $name, string $type): bool => SemanticIncrement::preserved(
        [],
        [],
        [$name => [ReflectionMethod::IS_PUBLIC, $type, false, []]],
        [EncodesSex::class],
    );
    expect($addition('encodedSex', '?Stdnum\Semantic\EncodedSex'))->toBeTrue()
        ->and($addition('suffix', '?string'))->toBeTrue()
        ->and($addition('getSuffix', '?string'))->toBeFalse()
        ->and($addition('hasSuffix', 'bool'))->toBeFalse()
        ->and($addition('replace', 'void'))->toBeFalse()
        ->and($addition('isLegacy', 'bool'))->toBeFalse();
});

it('isolates opt-in method additions from changes to the existing contracts', function (): void {
    $public = ReflectionMethod::IS_PUBLIC;
    $factory = $public | ReflectionMethod::IS_STATIC;
    $old = ['parse' => [$factory, 'self', false, [['input', 'string', null, false, false, false, []]]]];
    $new = $old + [
        'fromSource' => [$factory, '?self', false, [['source', 'Example', null, false, false, false, []]]],
        'toTarget' => [$public, 'Target', false, []],
    ];
    $check = static fn (array $candidate): bool => SemanticIncrement::methodsOnly($old, [], $candidate, []);
    expect($check($new))->toBeTrue()
        ->and($check($old))->toBeTrue()
        ->and(SemanticIncrement::preserved($old, [], $new, []))->toBeFalse()
        ->and(SemanticIncrement::methodsOnly($old, [], $new, [EncodesSex::class]))->toBeFalse()
        ->and($check(array_diff_key($new, $old)))->toBeFalse();
    foreach (['getSource', 'isVisible', 'hasCode', 'canRead', 'island', 'getaway', 'hashtag', 'canvas', '__call'] as $name) {
        expect($check($new + [$name => [$public, 'string', false, []]]))->toBeFalse();
    }
    foreach ([
        [$public, '', false, []],
        [$public, 'void', false, []],
        [$public, 'never', false, []],
        [$public, 'self', true, []],
        [$factory, 'self', false, [['source', '', null, false, false, false, []]]],
        [$factory, 'self', false, [['source', 'Example', null, false, false, true, []]]],
        [ReflectionMethod::IS_PRIVATE, 'self', false, []],
    ] as $method) {
        expect($check($new + ['convert' => $method]))->toBeFalse();
    }
    $new['parse'][3][0][0] = 'value';
    expect($check($new))->toBeFalse();
});

it('keeps the existing method modifiers, parameter defaults and return types', function (): void {
    $old = ['parse' => [ReflectionMethod::IS_PUBLIC | ReflectionMethod::IS_STATIC, 'self', false, [['input', 'string', '', true, false, false, []]]]];
    foreach ([0, 1, 3] as $index) {
        $changed = $old;
        $changed['parse'][$index] = match ($index) {
            0 => ReflectionMethod::IS_PUBLIC,
            1 => '?self',
            3 => [['input', 'string', 'x', true, false, false, []]],
        };
        expect(SemanticIncrement::methodsOnly($old, [], $changed, []))->toBeFalse();
    }
});
