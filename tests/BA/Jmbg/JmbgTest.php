<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BA\Jmbg;
use Stdnum\Contract\Corroboration;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the qualified Jmbg field and its boundaries', function (): void {
    expect(class_exists(Jmbg::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/ba-jmbg.json');
    expect($rows)->toHaveCount(57);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? $row['input'] : null;
        expect(Outcome::of(fn () => Jmbg::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Jmbg::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Jmbg::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Jmbg::corroboration())->toBe([Corroboration::EmbeddedDate])
        ->and(method_exists(Jmbg::class, 'fake'))->toBeTrue();
});

it('preserves the Jmbg field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Jmbg::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Jmbg::class, '2902000014998', '2902000014998', '290200001499X', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Jmbg::parse('2902000014998'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('includes the first civil day of the synthetic JMB month and caps the encoded day there', function (): void {
    // At this local midnight the UTC date is still January 31.
    $start = new DateTimeImmutable('2016-02-01 00:00:00 +14:00');
    expect(fn () => Jmbg::fake(seed: 42, now: $start->modify('-1 second')))
        ->toThrow(InvalidArgumentException::class);

    $fields = Outcome::of(function () use ($start): array {
        $number = Jmbg::fake(seed: 42, now: $start);

        return [$number->getBirthDay(), $number->getBirthMonth(), $number->getBirthYearSuffix(), $number->getRegisterCode()];
    });

    expect($fields)->toBe([1, 2, '016', '11']);
});
