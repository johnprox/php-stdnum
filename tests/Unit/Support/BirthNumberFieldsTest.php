<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CZ\Rc as Czech;
use Stdnum\GenericInvalidReason;
use Stdnum\Semantic\EncodedSex;
use Stdnum\SK\Rc as Slovak;

// ČSSZ standard check and Slovak Act 301/1995 §2, separately. Ten-digit
// synthetic endings make the alternating digit sum divisible by eleven.
it('reads both birth-number widths across the 53/54 seam', function (string $code, string $expected, EncodedSex $sex): void {
    $reference = new DateTimeImmutable('2053-12-31');
    foreach ([Czech::class, Slovak::class] as $class) {
        $number = $class::parse($code, $reference);
        foreach ([$number, unserialize(serialize($number))] as $copy) {
            expect($copy->encodedBirthDate()->format('Y-m-d H:i:s e'))->toBe($expected.' 00:00:00 UTC')
                ->and($copy->encodedSex())->toBe($sex);
        }
        $made = $class::fake(birthDate: new DateTimeImmutable($expected), sex: strtolower($sex->name), seed: 3, now: $reference);
        expect($made->encodedBirthDate()->format('Y-m-d'))->toBe($expected)
            ->and($made->encodedSex())->toBe($sex);
    }
})->with([
    ['545101/888', '1854-01-01', EncodedSex::Female],
    ['531231/888', '1953-12-31', EncodedSex::Male],
    ['540101/4322', '1954-01-01', EncodedSex::Male],
    ['005229/4330', '2000-02-29', EncodedSex::Female],
    ['531231/4326', '2053-12-31', EncodedSex::Male],
]);

it('removes Czech overflow only on the admitted ten-digit bands', function (string $code, string $expected, EncodedSex $sex): void {
    $number = Czech::parse($code);
    expect($number->encodedBirthDate()->format('Y-m-d'))->toBe($expected)
        ->and($number->encodedSex())->toBe($sex)
        ->and(Slovak::check($code))->toBe(GenericInvalidReason::InvalidDate);
})->with([
    ['007101/4328', '2000-01-01', EncodedSex::Female],
    ['002101/4323', '2000-01-01', EncodedSex::Male],
    ['007229/4321', '2000-02-29', EncodedSex::Female],
    ['002229/4327', '2000-02-29', EncodedSex::Male],
]);
