<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BG\Egn;
use Stdnum\BG\Pnf;
use Stdnum\CZ\Ico;
use Stdnum\CZ\Rc;
use Stdnum\ES\Dni;
use Stdnum\IE\Pps;
use Stdnum\LV\PersonasKods;
use Stdnum\NL\Bsn;
use Stdnum\NL\Rsin;

// Synthetic vectors from the independent national suites. A personal-looking
// text alone cannot establish the registered person's category.
it('projects only the DNI and NIE forms of Spanish NIF', function (): void {
    foreach (['12345678Z', 'X1234567L'] as $value) {
        $dni = new Dni($value);
        expect($dni->toVat())->toEqual(new Stdnum\ES\Vat($value))
            ->and($dni->toVat()->toDni())->toEqual($dni);
    }
    foreach (['M1234567L', 'K0000000T', 'A98927205'] as $other) {
        expect((new Stdnum\ES\Vat($other))->toDni())->toBeNull();
    }
});

it('keeps Czech control exceptions and the special leading-six branch separate', function (): void {
    $day = new DateTimeImmutable('2026-06-15');
    $ico = new Ico('81716753');
    expect($ico->toVat()?->value())->toBe('81716753')
        ->and($ico->toVat()->toIco())->toEqual($ico)
        ->and($ico->toVat()->toRc($day))->toBeNull()
        ->and((new Ico('81716752'))->toVat())->toBeNull();
    $other = new Stdnum\CZ\Vat('612402963', $day);
    expect($other->toIco())->toBeNull()->and($other->toRc($day))->toBeNull();
    foreach (['7103194175', '991231581'] as $value) {
        $rc = new Rc($value, $day);
        expect($rc->toVat($day)?->value())->toBe($value)
            ->and($rc->toVat($day)->toRc($day)?->value())->toBe($value)
            ->and($rc->toVat($day)->toIco())->toBeNull();
    }
    expect((new Rc('7103194175', $day))->toVat(new DateTimeImmutable('1970-01-01')))->toBeNull();
});

it('preserves both Latvian personal VAT layouts at the supplied civil day', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    foreach (['16117512867', '32000000000'] as $value) {
        $id = new PersonasKods($value, $now);
        expect($id->toVat($now)?->value())->toBe($value)
            ->and($id->toVat($now)->toPersonasKods($now)?->value())->toBe($value);
    }
    expect((new Stdnum\LV\Vat('52000000000', $now))->toPersonasKods($now))->toBeNull()
        ->and((new Stdnum\LV\Vat('16117512867', $now))->toPersonasKods(new DateTimeImmutable('1970-01-01')))->toBeNull();
});

it('requires a separate sole-trader interpretation for an Irish PPS candidate', function (): void {
    $pps = new Pps('6238994G');
    expect($pps->toSoleTraderVat()?->value())->toBe('6238994G')
        ->and($pps->toSoleTraderVat()->toPpsCandidate())->toEqual($pps)
        ->and((new Stdnum\IE\Vat('1234567WH'))->toPpsCandidate())->toBeNull()
        ->and((new Stdnum\IE\Vat('0+00000W'))->toPpsCandidate())->toBeNull();
});

it('does not project a BSN from a modern Dutch VAT identifier', function (): void {
    $rsin = new Rsin('001212126');
    $old = new DateTimeImmutable('2019-12-31');
    $current = new DateTimeImmutable('2020-01-01');
    $bsn = new Bsn('111222333');
    $vat = $bsn->toHistoricalVat('02', $old);
    expect($rsin->toVat('01')->value())->toBe('001212126B01')
        ->and($rsin->toVat('01')->toRsinCandidate()?->value())->toBe('001212126')
        ->and((new Stdnum\NL\Vat('000099998B57'))->toRsinCandidate())->toBeNull()
        ->and($vat->value())->toBe('111222333B02')
        ->and($vat->toHistoricalBsn($old)?->value())->toBe('111222333')
        ->and($vat->toHistoricalBsn($current))->toBeNull()
        ->and($bsn->toHistoricalVat('02', $current))->toBeNull()
        ->and(fn () => $rsin->toVat('1'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $bsn->toHistoricalVat('2', $current))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $bsn->toHistoricalVat('A2', $current))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $bsn->toHistoricalVat('0 2', $old))->toThrow(InvalidArgumentException::class);
});

it('limits Bulgarian personal VAT projections to the prior registration regime and specified component', function (): void {
    $old = new DateTimeImmutable('2023-12-31');
    $current = new DateTimeImmutable('2024-01-01');
    $egn = new Egn('8032050938', $old);
    $pnf = new Pnf('0000000011');
    expect($egn->toHistoricalVat($old)?->value())->toBe('8032050938')
        ->and($egn->toHistoricalVat($old)->toHistoricalEgn($old)?->value())->toBe('8032050938')
        ->and($egn->toHistoricalVat($old)->toHistoricalEgn($current))->toBeNull()
        ->and($egn->toHistoricalVat($current))->toBeNull()
        ->and($pnf->toHistoricalVat($old)?->value())->toBe('0000000011')
        ->and($pnf->toHistoricalVat($old)->toHistoricalPnf($old)?->value())->toBe('0000000011')
        ->and($pnf->toHistoricalVat($old)->toHistoricalEgn($old))->toBeNull()
        ->and($pnf->toHistoricalVat($current))->toBeNull()
        ->and($pnf->toHistoricalVat($old)->toHistoricalPnf($current))->toBeNull()
        ->and((new Stdnum\BG\Vat('0000000019', $old))->toHistoricalPnf($old))->toBeNull()
        // Weight 3 on the sole nonzero body digit gives 12. Neither EGN nor NRA matches.
        ->and((new Pnf('0000000402'))->toHistoricalVat($old)?->value())->toBe('0000000402')
        ->and((new Stdnum\BG\Vat('0000000402', $old))->toHistoricalPnf($old)?->value())->toBe('0000000402')
        ->and((new Pnf('0000000400'))->toHistoricalVat($old))->toBeNull()
        ->and((new Pnf('0000000019'))->toHistoricalVat($old))->toBeNull()
        ->and((new Stdnum\BG\Vat('700000007', $old))->toHistoricalPnf($old))->toBeNull();
});
