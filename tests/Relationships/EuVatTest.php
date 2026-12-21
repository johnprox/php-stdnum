<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\NationalVatNumber;
use Stdnum\EU\InvalidVatException;
use Stdnum\EU\Vat;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

it('round trips every registered national VAT through its own EU prefix', function (): void {
    $samples = IdentifierSamples::all();
    $now = new DateTimeImmutable(IdentifierSamples::NOW);
    $count = 0;
    foreach (Registry::all() as $row) {
        $type = $row['class'];
        if (! is_a($type, NationalVatNumber::class, true)) {
            continue;
        }
        expect($row['iso'])->toBeString()->not->toBeEmpty();
        $canonical = $samples[$type]['canonical'];
        $prefix = $row['iso'] === 'GR' ? 'EL' : $row['iso'];
        $eu = Vat::parse($prefix.$canonical, $now);
        $national = $eu->toNational();
        expect($national::class)->toBe($type)
            ->and($national->value())->toBe($canonical)
            ->and($eu->toNational())->toBe($national)
            ->and(Vat::fromNational($national, $now)->value())->toBe($prefix.$canonical)
            ->and(json_encode($eu))->toBe(json_encode($prefix.$canonical))
            ->and(unserialize(serialize($eu))->toNational()->value())->toBe($canonical);
        $count++;
    }
    expect($count)->toBe(27);
});

it('keeps canonical Greek, Romanian and French prefixes distinct from national text', function (): void {
    expect(Vat::fromNational(Vat::parse('GR60000009')->toNational())->value())->toBe('EL060000009')
        ->and(Vat::fromNational(new Stdnum\RO\Vat('11111110'))->value())->toBe('RO11111110')
        ->and(Vat::fromNational(new Stdnum\FR\Vat('FR700000003'))->value())->toBe('FRFR700000003');
});

it('requires a civil reference on temporal national inputs and revalidates it', function (string $input): void {
    $now = new DateTimeImmutable('2026-01-01 UTC');
    $national = Vat::parse($input, $now)->toNational();
    expect(fn () => Vat::fromNational($national))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Vat::fromNational($national, new DateTimeImmutable('1970-01-01 UTC')))->toThrow(InvalidVatException::class)
        ->and(Vat::fromNational($national, $now)->value())->toBe($input);
})->with(['CZ7103194175', 'LV16117512867']);

it('rejects third-party delegates before reading their VAT number', function (): void {
    $delegate = new class () implements NationalVatNumber {
        public static function fromNationalNumber(string $number): self
        {
            return new self();
        }

        public static function tryParse(string $value): ?self
        {
            return null;
        }

        public static function corroboration(): array
        {
            return [];
        }

        public function value(): string
        {
            throw new LogicException('An unregistered delegate must not provide the VAT body.');
        }

        public function compact(): string
        {
            return $this->value();
        }
    };
    expect(fn () => Vat::fromNational($delegate))->toThrow(InvalidArgumentException::class);
});
