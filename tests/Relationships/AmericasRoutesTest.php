<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AU\Abn;
use Stdnum\AU\Acn;
use Stdnum\AU\Arbn;
use Stdnum\CO\Nit;
use Stdnum\CO\Nuip;
use Stdnum\EC\Ci;
use Stdnum\EC\Ruc;
use Stdnum\GT\Cui;
use Stdnum\GT\Nit as GuatemalanNit;
use Stdnum\MX\Curp;
use Stdnum\MX\Rfc;
use Stdnum\PY\Cedula;
use Stdnum\PY\Ruc as ParaguayanRuc;

// Australian Corporations Act ss 153 and 601DE. The very same nine
// digits pass both ASIC controls. The caller must select the register.
it('projects only a possible Australian registration with the matching suffix', function (): void {
    $abn = new Abn('89000000019');
    $acn = $abn->toMatchingAcn();
    $arbn = $abn->toMatchingArbn();
    expect($acn)->toBeInstanceOf(Acn::class)
        ->and($arbn)->toBeInstanceOf(Arbn::class)
        ->and($acn->value())->toBe('000000019')
        ->and($arbn->value())->toBe('000000019')
        ->and(Abn::fromRegistrationNumber($acn, '89'))->toEqual($abn)
        ->and(Abn::fromRegistrationNumber($arbn, '89'))->toEqual($abn)
        ->and((new Abn('80000000001'))->toMatchingAcn())->toBeNull()
        ->and((new Abn('80000000001'))->toMatchingArbn())->toBeNull();
});

// DIAN IN-CAC-0237 pp. 20–21. This route requires the ordinary
// citizenship-card assignment, independently of width and DV.
it('limits the Colombian citizenship route to the qualified numeric bodies', function (): void {
    foreach (['1', '00000001', '99999999', '1000000000', '2000000001'] as $body) {
        $citizen = Nuip::fromCitizenshipNit(new Nit($body));
        expect($citizen)->toBeInstanceOf(Nuip::class)
            ->and($citizen->value())->toBe($body)
            ->and($citizen->toNit()->value())->toBe($body);
    }
    foreach (['0', '600000001', '800000001', '0120000001', '12345678901'] as $body) {
        expect(Nuip::fromCitizenshipNit(new Nit($body)))->toBeNull();
    }
});

// Ecuador, RUC regulation art. 3. No source discriminator between
// the civil route and a separately assigned SRI number.
it('retains the first ten positions when the Ecuadorian civil route is known', function (): void {
    $ruc = new Ruc('0123456789001');
    $ci = Ci::fromCivilRuc($ruc);
    expect($ci)->toBeInstanceOf(Ci::class)
        ->and($ci->value())->toBe('0123456789')
        ->and($ci->toRuc()->value())->toBe($ruc->value())
        ->and(Ci::fromCivilRuc((new Ci('3000000001'))->toRuc())->value())->toBe('3000000001');
});

// Paraguay RG 133/2023 art. 1. The separate 50 and 80 million
// taxpayer series cannot establish a civil assignment.
it('avoids projecting alternative Paraguayan assignments and duplicate letters', function (): void {
    foreach (['123', '00001234', '12345678', '49999999'] as $body) {
        $civil = Cedula::fromCivilRuc(new ParaguayanRuc($body));
        expect($civil)->toBeInstanceOf(Cedula::class)
            ->and($civil->value())->toBe($body)
            ->and($civil->toRuc()->value())->toBe($body);
    }
    foreach (['000', '123A', '50000000', '80000000', '99999999'] as $other) {
        expect(Cedula::fromCivilRuc(new ParaguayanRuc($other)))->toBeNull();
    }
    expect((new Cedula('50000000'))->toRuc())->toBeNull()
        ->and((new Cedula('80000000'))->toRuc())->toBeNull();
});

// SAT registration profile of 4 October 2023, Decree 39-2010 art. 1.
it('joins the Guatemalan nine-digit SAT assignment only with explicit civil codes', function (): void {
    $nit = new GuatemalanNit('00123456-7');
    $cui = Cui::fromNineDigitNit($nit, departmentCode: '01', municipalityCode: '02');
    expect($cui)->toBeInstanceOf(Cui::class)
        ->and($cui->value())->toBe('0012345670102')
        ->and($cui->toNineDigitNit()->value())->toBe($nit->value());
    foreach (['12345678', '12345678K', '1234567890'] as $body) {
        expect(Cui::fromNineDigitNit(new GuatemalanNit($body), '01', '02'))->toBeNull();
    }
    foreach ([['0', '001'], ['001', '0'], ['0A', '01'], ['01', '０１'], ['01', "12\n"]] as [$department, $municipality]) {
        expect(fn () => Cui::fromNineDigitNit($nit, $department, $municipality))->toThrow(InvalidArgumentException::class);
    }
});

// FONACOT portal manual, figure 11. CNBV report 1411 columns 13–14
// records exceptions on both name and date. Compare the literal fields.
it('compares only a personal RFC and distinguishes unavailable from different', function (): void {
    $day = new DateTimeImmutable('2026-06-15');
    $curp = new Curp('AAAA000101MVZLLNA1', $day);
    $rfc = new Rfc('AAAA00010100A');
    expect($rfc->sharesCurpPrefix($curp))->toBeTrue()
        ->and((new Rfc('AAÑA00010100A'))->sharesCurpPrefix($curp))->toBeFalse()
        ->and((new Rfc('AAAA00010200A'))->sharesCurpPrefix($curp))->toBeFalse()
        ->and((new Rfc('BAAA00010100A'))->sharesCurpPrefix($curp))->toBeFalse();
    foreach (['AAA00010100A', 'ÑBC00010100A', 'XAXX010101000', 'XEXX010101000', 'EXTF900101NI1', 'EXT990101NI1'] as $unavailable) {
        $other = new Rfc($unavailable);
        expect($other->sharesCurpPrefix($curp))->toBeNull()
            ->and($other->toCurpCandidate('MVZLLNA1', $day))->toBeNull();
    }
});

it('requires eight additional CURP positions and validates at the supplied civil day', function (): void {
    $rfc = new Rfc('AAAA00010100A');
    $before = serialize($rfc);
    $day = new DateTimeImmutable('2026-06-15');
    $candidate = $rfc->toCurpCandidate('MVZLLNA1', $day);
    expect($candidate)->toBeInstanceOf(Curp::class)
        ->and($candidate->value())->toBe('AAAA000101MVZLLNA1')
        ->and($rfc->sharesCurpPrefix($candidate))->toBeTrue()
        ->and($rfc->toCurpCandidate('MVZLLNA1', new DateTimeImmutable('1999-12-31')))->toBeNull()
        ->and($rfc->toCurpCandidate('MZZLLNA1', $day))->toBeNull()
        ->and((new Rfc('AAÑA00010100A'))->toCurpCandidate('MVZLLNA1', $day))->toBeNull()
        ->and((new Rfc('AAAA00023100A'))->toCurpCandidate('MVZLLNA1', $day))->toBeNull()
        ->and(serialize($rfc))->toBe($before);
    foreach (['MVZLLNA', 'mvzllna1', "MVZLLNA1\n", 'MVZLLNA１', 'MVZLLNA10'] as $tail) {
        expect(fn () => $rfc->toCurpCandidate($tail, $day))->toThrow(InvalidArgumentException::class);
    }
});
