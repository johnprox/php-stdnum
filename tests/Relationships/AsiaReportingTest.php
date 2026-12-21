<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\HK\Hkid;
use Stdnum\PK\Ntn;

// DPO COM000002/3, using synthetic identifiers in both civil widths and an explicit reporting character.
it('keeps the Hong Kong civil identifier separate from the reporting character', function (string $body, string $report, string $character): void {
    $full = new Hkid($report);
    $civil = $full->toCivilNumber();
    expect($civil)->toBeInstanceOf(Hkid::class)
        ->and($civil->value())->toBe($body)
        ->and($civil->checkCharacter())->toBeNull()
        ->and($civil->toCivilNumber()->value())->toBe($body)
        ->and($civil->withCheckCharacter($character)->value())->toBe($body.$character)
        ->and($civil->withCheckCharacter($character)->toCivilNumber()->value())->toBe($body)
        ->and($full->withCheckCharacter('9')->value())->toBe($body.'9')
        ->and($full->checkCharacter())->toBe($character)
        ->and(json_encode($full))->toBe('"'.$body.$character.'"')
        ->and(unserialize(serialize($full))->toCivilNumber()->value())->toBe($body);
})->with([
    ['Q000001', 'q000001(a)', 'A'],
    ['QQ000002', 'QQ0000020', '0'],
]);

it('requires a canonical Hong Kong processing character supplied separately', function (): void {
    $civil = Hkid::fake(seed: 42);
    foreach (['', '(A)', 'a', 'B', '00', '１', "0\n"] as $character) {
        expect(fn () => $civil->withCheckCharacter($character))->toThrow(InvalidArgumentException::class);
    }
});

// SBP numeric ITRS instruction and 2019 depositor reporting example. Retain the supplied digit externally.
it('constructs the eight-digit Pakistani reporting field without guessing the discarded check', function (): void {
    $ntn = new Ntn('0123456-7');
    $report = $ntn->toNumericItrs('7');
    expect($report)->toBe('01234567')
        ->and((new Ntn($report))->value())->toBe('0123456')
        ->and($ntn->toNumericItrs('0'))->toBe('01234560')
        ->and($ntn->value())->toBe('0123456')
        ->and(json_encode($ntn))->toBe('"0123456"')
        ->and((new Ntn('R000001'))->toNumericItrs('7'))->toBeNull();
    foreach (['', '-7', '17', 'A', '７', "7\n"] as $check) {
        expect(fn () => $ntn->toNumericItrs($check))->toThrow(InvalidArgumentException::class);
    }
});
