<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\ES\Cae;
use Stdnum\ES\Cups;
use Stdnum\ES\CupsProfile;
use Stdnum\EU\Excise;

it('retains the CAE edition unless explicitly converted', function (): void {
    $first = new Cae('01C1007Q');
    $current = $first->toModern();
    expect($first->value())->toBe('01C1007Q')
        ->and($current->value())->toBe('ES00001C1007Q')
        ->and($current->toModern()->value())->toBe($current->value())
        ->and($current->toHistoricalCandidate()?->value())->toBe($first->value())
        ->and((new Cae('ES00090BC0Z2A'))->toHistoricalCandidate())->toBeNull();
});

it('projects only the modern Spanish CAE layout in the excise operator context', function (): void {
    $current = new Cae('ES00090BC0Z2A');
    $seed = $current->toExciseOperatorCandidate();
    expect($seed)->toBeInstanceOf(Excise::class)
        ->and($seed?->value())->toBe('ES00090BC0Z2A')
        ->and($seed?->toSpanishCae()?->value())->toBe($current->value())
        ->and((new Cae('01C1007Q'))->toExciseOperatorCandidate())->toBeNull()
        ->and((new Excise('ES00190BC0Z2A'))->toSpanishCae())->toBeNull()
        ->and((new Excise('DK00090BC0Z2A'))->toSpanishCae())->toBeNull();
});

it('applies the selected electricity controls when extending the supply point', function (): void {
    $base = new Cups('ES1234123456789012JY');
    $point = $base->withExtension('0F', CupsProfile::Electricity);
    expect($point?->value())->toBe('ES1234123456789012JY0F')
        ->and($point?->toBaseCups()->value())->toBe($base->value())
        ->and($point?->withExtension('9Z', CupsProfile::Electricity)?->extension())->toBe('9Z')
        ->and($base->withExtension('AZ', CupsProfile::Electricity))->toBeNull()
        ->and($base->withExtension('AZ', CupsProfile::General)?->extension())->toBe('AZ')
        ->and((new Cups('ES0987543210987654AA'))->withExtension('0F', CupsProfile::Electricity))->toBeNull();
    foreach (['', 'ab', '０F', '0F ', "0F\n"] as $invalid) {
        expect(fn () => $base->withExtension($invalid, CupsProfile::General))->toThrow(InvalidArgumentException::class);
    }
});
