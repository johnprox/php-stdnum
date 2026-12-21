<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Global\Doi;
use Stdnum\Global\Gtin13;
use Stdnum\Global\Isan;
use Stdnum\Global\Isbn10;
use Stdnum\Global\Isbn13;
use Stdnum\Global\Ismn;
use Stdnum\Global\IsmnFormat;
use Stdnum\Global\Issn;
use Stdnum\Global\Visan;
use Stdnum\Global\VisanVersionKind;

it('separates the 978 and 979 book forms from the 9790 music block', function (): void {
    // GS1 General Specifications 26.0 §2.1.3.4 and footnote 1.
    $legacy = Isbn10::parse('0-306-40615-2');
    $book = $legacy->toIsbn13();
    expect($book->compact())->toBe('9780306406157')
        ->and($book->toGtin13())->toEqual(Gtin13::parse('9780306406157'))
        ->and($book->toGtin13()->toIsbn13()?->toIsbn10())->toEqual($legacy);
    foreach (['9780306406157', '9791090636071'] as $digits) {
        $product = Gtin13::parse($digits);
        expect($product->toIsbn13())->toEqual(Isbn13::parse($digits))
            ->and($product->toIsbn13()->toGtin13())->toEqual($product)
            ->and($product->toIsmn())->toBeNull()
            ->and($product->toIssn())->toBeNull()
            ->and($product->serialPublicationVariant())->toBeNull();
    }
    $score = Ismn::parse('M060115615');
    $music = Gtin13::parse('9790060115615');
    expect($score->toGtin13())->toEqual($music)
        ->and($music->toIsmn())->toEqual($score)
        ->and($music->toIsmn()->format(IsmnFormat::Legacy))->toBe('M060115615')
        ->and($music->toIsbn13())->toBeNull()
        ->and($music->toIssn())->toBeNull()
        ->and(Gtin13::parse('9791090636071')->toIsbn13()->toIsbn10())->toBeNull();
});

it('recovers the ISSN check including X separately from its commercial variant', function (): void {
    // Constructed correction to the GS1 FAQ (118 modulo 11 needs 3), plus MOD11 endpoints.
    $serial = Issn::parse('0174-7363');
    expect($serial->toGtin13()->compact())->toBe('9770174736005')
        ->and($serial->toGtin13('01')->compact())->toBe('9770174736012')
        ->and($serial->toGtin13('99')->compact())->toBe('9770174736999')
        ->and(Gtin13::parse('9770000006005')->toIssn()?->compact())->toBe('0000006X')
        ->and(Gtin13::parse('9770000000041')->toIssn()?->compact())->toBe('00000000');
    foreach (range(0, 99) as $variant) {
        $digits = sprintf('%02d', $variant);
        $product = $serial->toGtin13(variant: $digits);
        expect($product->toIssn())->toEqual($serial)
            ->and($product->serialPublicationVariant())->toBe($digits)
            ->and($product->toIssn()->toGtin13($product->serialPublicationVariant()))->toEqual($product)
            ->and($product->toIsbn13())->toBeNull()
            ->and($product->toIsmn())->toBeNull();
    }
    $ordinary = Gtin13::parse('9521101530001');
    expect($ordinary->toIssn())->toBeNull()
        ->and($ordinary->serialPublicationVariant())->toBeNull()
        ->and($ordinary->toIsbn13())->toBeNull()
        ->and($ordinary->toIsmn())->toBeNull();
});

it('requires an explicit matching ISBN-A registration group and publisher', function (): void {
    // DOI Foundation, Syntax of ISBN-A. Synthetic boundary splits preserve the ISBN control.
    foreach ([
        ['9780306406157', '0306', '10.978.0306/406157'],
        ['9791090636071', '10906', '10.979.10906/36071'],
        ['9780000000002', '000', '10.978.000/0000002'],
        ['9780000000002', '00000000', '10.978.00000000/02'],
    ] as [$digits, $prefix, $expected]) {
        $isbn = Isbn13::parse($digits);
        $doi = $isbn->toIsbnA(groupAndPublisher: $prefix);
        expect($doi)->toEqual(Doi::parse($expected))
            ->and($doi->toIsbn13())->toEqual($isbn)
            ->and(Doi::parse('https://doi.org/'.$expected)->toIsbn13()->toIsbnA($prefix))->toEqual($doi);
    }
    $isbn = Isbn13::parse('9780306406157');
    foreach (['', '03', '030640615', '030-6', '0307', '0306 ', '０３０６', "0306\n"] as $invalid) {
        expect(fn () => $isbn->toIsbnA($invalid))->toThrow(InvalidArgumentException::class);
    }
    foreach (['10.978.0306/406158', '10.979.0060/115615', '10.978.0306/40615', '10.978.0306/4061570',
        '10.978.0306/406157-', '10.978.0306/406157/2', '10.978.0306/406157X', '10.978.03/06406157',
        '10.978.030640615/7', '10.1000/9780306406157', '11.978.0306/406157', '10.978.03.06/406157'] as $ordinary) {
        expect(Doi::parse($ordinary)->toIsbn13())->toBeNull();
    }
});

it('builds a checked V-ISAN with an explicit version and keeps the original work', function (): void {
    // ISAN-IA Check Characters Calculation v2.0 §3. MOD 37,36 over 24 hex digits.
    $work = Isan::parse('ISAN 0000-0000-3A8D-0000-Z');
    foreach ([
        ['00000000', '6', VisanVersionKind::None],
        ['00000001', '4', VisanVersionKind::Public],
        ['0000002f', '5', VisanVersionKind::Public],
        ['F0000000', 'E', VisanVersionKind::Private],
        ['FFFFFFFF', '4', VisanVersionKind::Private],
    ] as [$version, $control, $kind]) {
        $full = $work->toVisan(version: $version);
        expect($full)->toEqual(Visan::parse('000000003A8D0000Z'.strtoupper($version).$control))
            ->and($full->getVersionKind())->toBe($kind)
            ->and($full->getIsan())->toEqual($work)
            ->and($full->getIsan()->toVisan($full->getVersion()))->toEqual($full);
    }
    foreach (['', '0000000', '000000000', "00000000\n", '0000-0000', '0000000G', '０0000000'] as $invalid) {
        expect(fn () => $work->toVisan($invalid))->toThrow(InvalidArgumentException::class);
    }
});
