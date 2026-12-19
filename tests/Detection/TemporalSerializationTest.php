<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\TemporalDetectable;
use Stdnum\Detection\ImplicitReference;
use Stdnum\Detection\Scope;
use Stdnum\EU\Vat as EuVat;
use Stdnum\Iso;
use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\Registry\Registry;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\Stdnum;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

it('restores a temporal match without exposing the implicit scan clock', function (string $class, string $value): void {
    // A broad scan collapses the EU dispatcher into its national delegate.
    $scope = $class === EuVat::class ? Scope::country(Iso::EU) : Scope::everything();
    $matches = Stdnum::detect($value, $scope);
    $parsed = array_column($matches->all(), 'parsed', 'id')[$class] ?? null;
    expect($parsed)->toBeInstanceOf($class);

    $allowed = [$class];
    if ($parsed instanceof Cnp || $parsed instanceof CodiceFiscale) {
        expect($parsed->__serialize()['reference']::class)->toBe(DateTimeImmutable::class);
        $allowed = [Cnp::class, CodiceFiscale::class, DateTimeImmutable::class];
    }

    $payload = serialize($parsed);
    expect($payload)->not->toContain(ImplicitReference::class);
    $copy = unserialize($payload, ['allowed_classes' => $allowed]);
    expect($copy)->toBeInstanceOf($class)
        ->and($copy->compact())->toBe($value)
        ->and($copy)->toEqual($parsed)
        ->and(serialize($copy))->toBe($payload);

    if ($parsed instanceof Cnp || $parsed instanceof CodiceFiscale) {
        expect($copy->getBirthDate())->toEqual($parsed->getBirthDate())
            ->and($copy->getBirthDateCandidates())->toEqual($parsed->getBirthDateCandidates())
            ->and($copy->centuryIsInferred)->toBe($parsed->centuryIsInferred);
    }
})->with(function (): iterable {
    $samples = IdentifierSamples::all();
    foreach (Registry::all() as $entry) {
        $class = $entry['class'];
        if (is_a($class, TemporalDetectable::class, true)) {
            yield $entry['id'] => [$class, $samples[$class]['valid']];
        }
    }
});

it('retains a caller-supplied clock subclass on a detected match', function (string $class): void {
    $now = new class ('2026-06-15 12:34:56.123456 Europe/Rome') extends DateTimeImmutable {};
    $matches = Stdnum::detect(IdentifierSamples::all()[$class]['valid'], Scope::everything(), $now);
    $parsed = array_column($matches->all(), 'parsed', 'id')[$class] ?? null;
    expect($parsed)->toBeInstanceOf($class)
        ->and($parsed->__serialize()['reference'])->toBe($now);
})->with([Cnp::class, CodiceFiscale::class]);
