<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AD\Passport;

// Synthetic padded values for the Andorran decree of 9 March 2016, article 5(6).
it('retains the Andorran 2016 personal positions without inventing renewal digits', function (string $initial, string $suffix, string $renewal): void {
    $old = new Passport($initial);
    $renewed = new Passport($renewal);
    $candidate = $old->to2016RenewalCandidate($suffix);
    expect($candidate)->toBeInstanceOf(Passport::class)
        ->and($candidate?->value())->toBe($renewal)
        ->and($candidate?->to2016InitialCandidate()?->value())->toBe($initial)
        ->and($renewed->to2016InitialCandidate()?->value())->toBe($initial)
        ->and($renewed->to2016InitialCandidate()?->to2016RenewalCandidate($suffix)?->value())->toBe($renewal)
        ->and($old->to2016InitialCandidate())->toBeNull()
        ->and($renewed->to2016RenewalCandidate($suffix))->toBeNull()
        ->and($old->__debugInfo())->toBe([])
        ->and(json_encode($old, JSON_THROW_ON_ERROR))->toBe('"'.$initial.'"')
        ->and(unserialize(serialize($old))->value())->toBe($initial);
})->with([
    ['0012345', '01', '01234501'],
    ['0000001', '00', '00000100'],
    ['0123456', '99', '12345699'],
]);

it('excludes independent Andorran document numbers and a seven-digit personal value that would overflow', function (): void {
    foreach (['O0123456', 'PP0123456', '1234567'] as $value) {
        $other = new Passport($value);
        expect($other->to2016RenewalCandidate('08'))->toBeNull()
            ->and($other->to2016InitialCandidate())->toBeNull();
    }
    $initial = new Passport('0012345');
    foreach (['', '0', '001', '０１', "01\n", '0O'] as $invalid) {
        expect(fn () => $initial->to2016RenewalCandidate($invalid))->toThrow(InvalidArgumentException::class);
    }
});
