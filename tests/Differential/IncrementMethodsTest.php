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
