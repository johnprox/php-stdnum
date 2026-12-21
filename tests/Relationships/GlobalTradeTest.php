<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Global\Gtin12;
use Stdnum\Global\Gtin13;
use Stdnum\Global\Gtin14;
use Stdnum\Global\Gtin8;

it('represents the GS1 retail examples at an explicitly selected width', function (): void {
    // GS1 2D in Retail 1.1.0, table 4-2. Prefixing zeros preserves MOD10.
    $short = Gtin8::parse('95200002');
    $upc = Gtin12::parse('012345000058');
    $ean = Gtin13::parse('9521101530001');
    foreach ([$short, $upc, $ean] as $source) {
        $snapshot = serialize($source);
        expect($source->toGtin14())->toBeInstanceOf(Gtin14::class)
            ->and(serialize($source))->toBe($snapshot);
    }
    expect($short->toGtin14()->compact())->toBe('00000095200002')
        ->and($upc->toGtin14()->compact())->toBe('00012345000058')
        ->and($ean->toGtin14()->compact())->toBe('09521101530001')
        ->and($upc->toGtin13()->compact())->toBe('0012345000058')
        ->and($upc->toGtin13()->toGtin12())->toEqual($upc)
        ->and($ean->toGtin12())->toBeNull();

    $field = Gtin14::parse('00000095200002');
    expect($field->toGtin8())->toEqual($short)
        ->and($field->toGtin12()?->compact())->toBe('000095200002')
        ->and($field->toGtin13()?->compact())->toBe('0000095200002')
        ->and($upc->toGtin14()->toGtin8())->toBeNull()
        ->and($upc->toGtin14()->toGtin12())->toEqual($upc)
        ->and($ean->toGtin14()->toGtin12())->toBeNull()
        ->and($ean->toGtin14()->toGtin13())->toEqual($ean);
});

it('removes only the specified zero filler including on ambiguous and boundary values', function (): void {
    foreach (range(0, 12) as $position) {
        // One nonzero position. The complete alternating sum is ten.
        $field = Gtin14::parse(str_repeat('0', $position).'1'.str_repeat('0', 12 - $position).($position % 2 ? '9' : '7'));
        expect($field->toGtin8()?->toGtin14())->toEqual($position >= 6 ? $field : null)
            ->and($field->toGtin12()?->toGtin14())->toEqual($position >= 2 ? $field : null)
            ->and($field->toGtin13()?->toGtin14())->toEqual($position >= 1 ? $field : null);
    }
    foreach (range(1, 32) as $seed) {
        $upc = Gtin12::fake(seed: $seed);
        expect(Gtin8::fake(seed: $seed)->toGtin14()->toGtin8())->toEqual(Gtin8::fake(seed: $seed))
            ->and($upc->toGtin13()->toGtin12())->toEqual($upc)
            ->and($upc->toGtin14()->toGtin12())->toEqual($upc)
            ->and(Gtin13::fake(seed: $seed)->toGtin14()->toGtin13())->toEqual(Gtin13::fake(seed: $seed));
    }
});

it('uses all four GS1 zero suppression rules and all ten UPC-E final symbol values', function (string $expanded, string $display): void {
    $source = Gtin12::parse($expanded);
    expect($source->toUpcE())->toBe($display)
        ->and(Gtin12::tryFromUpcE($display))->toEqual($source)
        ->and(Gtin12::tryFromUpcE(substr($display, 0, 7).(((int) $display[7] + 1) % 10)))->toBeNull();
})->with([
    // GS1 General Specifications 26.0, figures 5-15 through 5-18.
    ['012345000058', '01234558'],
    ['045670000080', '04567840'],
    ['034000005673', '03456703'],
    ['098400000751', '09847531'],
    // Table 5-7 expansions with independent GS1 MOD10 controls.
    ['012345000065', '01234565'],
    ['012345000072', '01234572'],
    ['012345000089', '01234589'],
    ['012345000096', '01234596'],
    ['012100000347', '01203417'],
    ['012200000346', '01203426'],
    ['012300000345', '01233435'],
    ['000000000000', '00000000'],
]);

it('accepts earlier UPC-E spellings only on input and keeps explicit scanner context', function (): void {
    // Figure 7-16 starred cases, in descending order of the sixth symbol character.
    foreach (['01234053' => '012340000053', '01230545' => '012300000055', '01223436' => '012200000346'] as $old => $full) {
        $upc = Gtin12::tryFromUpcE($old);
        expect($upc?->compact())->toBe($full)
            ->and($upc->toUpcE())->not->toBe($old)
            ->and(Gtin12::tryFromUpcE($upc->toUpcE()))->toEqual($upc);
    }
    expect(Gtin8::parse('01234558')->compact())->toBe('01234558')
        ->and(Gtin12::tryParse('01234558'))->toBeNull();
    foreach (['112345000055', '012345000041', '012300045674', '012345600050', '012345000959', '012340000954'] as $full) {
        expect(Gtin12::parse($full)->toUpcE())->toBeNull();
    }
    foreach (['', '123455', '1234558', '11234558', '012345580', '01234558 ', "01234558\n", '0１２３４５５8', '01234X58', '01234550'] as $invalid) {
        expect(Gtin12::tryFromUpcE($invalid))->toBeNull();
    }
});

it('keeps fixed-measure grouping keys distinct from zero padding and variable measure', function (): void {
    // GS1 General Specifications 26.0, tables 2-16 and 2-17. Adding indicator n
    // subtracts 3n from the previous control modulo ten.
    $item = Gtin12::parse('614141123452');
    foreach (str_split('96307418') as $index => $control) {
        $group = Gtin14::forGrouping($item, indicator: $index + 1);
        expect($group->compact())->toBe(($index + 1).'061414112345'.$control)
            ->and($group->groupingBase()?->compact())->toBe('00614141123452')
            ->and($group->groupingBase()?->toGtin12())->toEqual($item)
            ->and($group->toGtin13())->toBeNull();
    }
    $small = Gtin8::parse('95200002');
    $long = Gtin13::parse('9521101530001');
    expect(Gtin14::forGrouping($small, 1)->compact())->toBe('10000095200009')
        ->and(Gtin14::parse('10000095200009')->groupingBase()?->toGtin8())->toEqual($small)
        ->and(Gtin14::forGrouping($long, 8)->compact())->toBe('89521101530007')
        ->and(Gtin14::parse('89521101530007')->groupingBase()?->toGtin13())->toEqual($long)
        ->and($item->toGtin14()->groupingBase())->toBeNull()
        ->and(Gtin14::parse('90614141123455')->groupingBase())->toBeNull();
    foreach ([-1, 0, 9, 10] as $invalid) {
        expect(fn () => Gtin14::forGrouping($item, $invalid))->toThrow(InvalidArgumentException::class);
    }
});

it('excludes GS1 restricted circulation numbers from groupings at every representable width', function (): void {
    // GS1 26.0 tables 1-4 to 1-6 and §2.1.7.2. Controls use alternating 3/1 from the right.
    foreach (['00000000', '09900004', '20000004', '29900008'] as $digits) {
        foreach ([new Gtin8($digits), new Gtin12('0000'.$digits), new Gtin13('00000'.$digits)] as $item) {
            expect($item->toGtin14()->value())->toBe('000000'.$digits)
                ->and(fn () => Gtin14::forGrouping($item, 1))->toThrow(InvalidArgumentException::class);
        }
    }
    foreach (['200000000004', '400000000008', '000000123457'] as $digits) {
        foreach ([new Gtin12($digits), new Gtin13('0'.$digits)] as $item) {
            expect(fn () => Gtin14::forGrouping($item, 8))->toThrow(InvalidArgumentException::class);
        }
    }
    foreach (['2000000000008', '2900000000001'] as $digits) {
        expect(fn () => Gtin14::forGrouping(new Gtin13($digits), 1))->toThrow(InvalidArgumentException::class);
    }
});

it('preserves neighbouring GS1 prefixes and their zero-filled representations for grouping', function (): void {
    foreach (['10000007', '19900001', '30000001'] as $digits) {
        foreach ([new Gtin8($digits), new Gtin12('0000'.$digits), new Gtin13('00000'.$digits)] as $item) {
            expect(Gtin14::forGrouping($item, 8)->groupingBase()?->value())->toBe('000000'.$digits);
        }
    }
    foreach (['000100000009', '100000000007', '300000000001', '600000000002'] as $digits) {
        foreach ([new Gtin12($digits), new Gtin13('0'.$digits)] as $item) {
            expect(Gtin14::forGrouping($item, 1)->groupingBase()?->value())->toBe('00'.$digits);
        }
    }
    foreach (['1900000000002', '3000000000007'] as $digits) {
        expect(Gtin14::forGrouping(new Gtin13($digits), 8)->groupingBase()?->value())->toBe('0'.$digits);
    }
});
