<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AU\Abn;
use Stdnum\AU\Acn;
use Stdnum\AU\Arbn;
use Stdnum\AU\InvalidAbnException;
use Stdnum\BR\Cnpj;
use Stdnum\BR\InvalidCnpjException;
use Stdnum\CA\BusinessNumber;
use Stdnum\CA\GstHst;
use Stdnum\CA\Qst;
use Stdnum\CA\QstVariant;

// CRA memorandum 2-1, paragraphs 52–54. Synthetic BN9 + RT + reference4.
it('keeps the complete Canadian account reference separate from the business number', function (string $reference): void {
    $account = new GstHst(" 012345678 rt $reference ");
    $number = $account->toBusinessNumber();
    expect($number)->toBeInstanceOf(BusinessNumber::class)
        ->and($number->value())->toBe('012345678')
        ->and($account->referenceNumber())->toBe($reference)
        ->and($number->toGstHst(referenceNumber: $reference))->toBeInstanceOf(GstHst::class)
        ->and($number->toGstHst($reference)->value())->toBe('012345678RT'.$reference)
        ->and($number->toGstHst($reference)->toBusinessNumber()->value())->toBe('012345678')
        ->and(json_encode($account))->toBe('"012345678RT'.$reference.'"')
        ->and(unserialize(serialize($account))->referenceNumber())->toBe($reference);
})->with(['0000', '0001', '0203', '9999']);

it('requires four literal ASCII digits for a GST/HST reference', function (string $input): void {
    expect(fn () => (new BusinessNumber('000000000'))->toGstHst($input))->toThrow(InvalidArgumentException::class);
})->with(['', '001', '00123', '1234 ', "0001\n", '０１２３', 'RT01']);

it('projects only the nine-digit Québec SLFI layout to a federal number', function (): void {
    $number = new BusinessNumber('001234567');
    $qst = $number->toSlfiQst();

    expect($qst)->toBeInstanceOf(Qst::class)
        ->and($qst->variant())->toBe(QstVariant::NineDigit)
        ->and($qst->value())->toBe('001234567')
        ->and($qst->toBusinessNumber())->toBeInstanceOf(BusinessNumber::class)
        ->and($qst->toBusinessNumber()->value())->toBe($number->value())
        ->and((new Qst('098765432'))->toBusinessNumber()->toSlfiQst()->value())->toBe('098765432')
        ->and((new Qst('0012345678TQ0001'))->toBusinessNumber())->toBeNull()
        ->and((new Qst('NR00123456'))->toBusinessNumber())->toBeNull();
});

// RFB FAQ 14, 17, 23 and synthetic orders with the two Annex XV controls.
it('changes only the Brazilian establishment order and its dependent controls', function (string $input, string $order, string $expected): void {
    $original = new Cnpj($input);
    $other = $original->withEstablishmentOrder(order: $order);
    expect($other)->toBeInstanceOf(Cnpj::class)
        ->and($other->value())->toBe($expected)
        ->and($other->withEstablishmentOrder($original->getEstablishmentOrder())->value())->toBe($input)
        ->and($original->value())->toBe($input);
})->with([
    ['12345678000195', '000A', '12345678000A08'],
    ['12ABC34501DE35', '0001', '12ABC345000188'],
    ['00000000000191', 'ZZZZ', '00000000ZZZZ62'],
]);

it('preserves the CNPJ alphabet, width and all-zero exclusion', function (): void {
    $base = new Cnpj('00000000000191');
    expect(fn () => $base->withEstablishmentOrder('0000'))->toThrow(InvalidCnpjException::class);
    foreach (['01dE', '000', 'ABCDE', '0 01', "0001\n", 'ÉÉ'] as $order) {
        expect(fn () => $base->withEstablishmentOrder($order))->toThrow(InvalidArgumentException::class);
    }
});

// ASIC Appendix B gives ACN/ARBN controls 3 and 9. Enumerating all ABR
// leading pairs for those bodies gives [12] and [00, 89] respectively.
it('builds the matching Australian representation only for a unique or explicit control pair', function (Acn|Arbn $registration): void {
    $abn = Abn::fromRegistrationNumber($registration);
    expect($abn)->toBeInstanceOf(Abn::class)
        ->and($abn->value())->toBe('12000000073')
        ->and($abn->containsRegistrationNumber($registration))->toBeTrue()
        ->and($abn->containsRegistrationNumber(new Arbn('000000019')))->toBeFalse()
        ->and($abn->containsRegistrationNumber(new Acn('000000019')))->toBeFalse();
})->with([new Acn('000000073'), new Arbn('000000073')]);

it('selects the sole ABN pair at the first unambiguous residue', function (): void {
    // ASIC control 7. The ABR body weights give 278, or 11 modulo 89.
    // Only 88 among the hundred pairs makes (pair - 10 + 278) divisible by 89.
    expect(Abn::fromRegistrationNumber(new Acn('000000457'))?->value())->toBe('88000000457')
        ->and(Abn::fromRegistrationNumber(new Arbn('000000457'))?->value())->toBe('88000000457');
});

it('never chooses between two matching ABNs or substitutes an invalid supplied pair', function (): void {
    $registration = new Acn('000000019');
    expect(Abn::fromRegistrationNumber($registration))->toBeNull()
        ->and(Abn::fromRegistrationNumber($registration, checkDigits: '00')->value())->toBe('00000000019')
        ->and(Abn::fromRegistrationNumber($registration, checkDigits: '89')->value())->toBe('89000000019')
        ->and(fn () => Abn::fromRegistrationNumber($registration, '01'))->toThrow(InvalidAbnException::class);
    foreach (['0', '000', ' 00', '00 ', "00\n", '０１'] as $pair) {
        expect(fn () => Abn::fromRegistrationNumber($registration, $pair))->toThrow(InvalidArgumentException::class);
    }
});

it('agrees with the complete ABR leading-pair search across synthetic ASIC registrations', function (): void {
    for ($seed = 0; $seed < 128; $seed++) {
        $registration = Acn::fake(seed: $seed);
        $matches = [];
        for ($i = 0; $i <= 99; $i++) {
            $candidate = sprintf('%02d', $i).$registration->value();
            $sum = -10;
            foreach ([10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19] as $position => $weight) {
                $sum += $weight * (int) $candidate[$position];
            }
            if ($sum % 89 === 0) {
                $matches[] = $candidate;
            }
        }
        expect(Abn::fromRegistrationNumber($registration)?->value())->toBe(count($matches) === 1 ? $matches[0] : null);
    }
});
