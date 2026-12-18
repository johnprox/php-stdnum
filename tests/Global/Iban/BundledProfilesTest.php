<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Global\Internal\IbanProfiles;
use Stdnum\MissingResourceException;

function readIbanProfileFixture(array $data, string $country): array
{
    try {
        $rows = (new ReflectionMethod(IbanProfiles::class, 'load'))->invoke(null, $data, $country);

        return ['rows' => $rows];
    } catch (Throwable $error) {
        $expected = dirname(__DIR__, 3).'/resources/bank/iban-profiles.generated.php';

        return ['error' => $error::class, 'names_file' => $error instanceof MissingResourceException && realpath($error->path) === $expected];
    }
}

function exampleIbanTable(): array
{
    $fixture = json_decode(file_get_contents(__DIR__.'/registry-103.json'), true, flags: JSON_THROW_ON_ERROR);
    $countries = array_column($fixture['profiles'], 'country');

    return [
        'release' => 103,
        'published' => '2026-09-17',
        'profiles' => array_fill_keys($countries, ['length' => 17, 'pattern' => '/example/', 'bank' => [0, 3], 'branch' => [3, 10], 'extra' => 'private']),
    ];
}

it('retains only the public fields in the ordered IBAN table and reuses it for future lookups', function (): void {
    $table = exampleIbanTable();
    $expected = array_fill_keys(array_keys($table['profiles']), ['length' => 17, 'pattern' => '/example/', 'bank' => [0, 3], 'branch' => [3, 10]]);
    expect(readIbanProfileFixture($table, 'DE'))->toBe(['rows' => $expected])
        ->and((new ReflectionProperty(IbanProfiles::class, 'profiles'))->getValue())->toBe($expected);
    $result = IbanProfiles::forCountry('DE');
    expect($result)->toBe($expected['DE']);
    $result['length'] = 1;
    $result['bank'][0] = 2;
    $result['branch'][1] = 0;
    expect(IbanProfiles::forCountry('DE'))->toBe($expected['DE'])
        ->and(IbanProfiles::forCountry('ZZ'))->toBeNull();
});

it('rejects a damaged IBAN table header and allows another load', function (array $changes, ?string $missing = null): void {
    $table = array_replace(exampleIbanTable(), $changes);
    if ($missing !== null) {
        unset($table[$missing]);
    }
    expect(readIbanProfileFixture($table, 'DE'))->toBe(['error' => MissingResourceException::class, 'names_file' => true])
        ->and((new ReflectionProperty(IbanProfiles::class, 'profiles'))->getValue())->toBeNull();
})->with([
    'missing release' => [[], 'release'],
    'different release' => [['release' => 104]],
    'string release' => [['release' => '103']],
    'missing date' => [[], 'published'],
    'different date' => [['published' => '2026-09-18']],
    'missing profiles' => [[], 'profiles'],
    'non-array profiles' => [['profiles' => 'broken']],
    'too few' => [['profiles' => array_fill(0, 88, ['length' => 17, 'pattern' => '/example/'])]],
    'too many' => [['profiles' => array_fill(0, 90, ['length' => 17, 'pattern' => '/example/'])]],
]);

it('preserves the requested IBAN row failure and retries incomplete tables', function (mixed $damaged): void {
    $table = exampleIbanTable();
    if (is_array($damaged)) {
        $damaged += ['bank' => [0, 3], 'branch' => null];
    }
    $table['profiles']['DE'] = $damaged;
    $cache = new ReflectionProperty(IbanProfiles::class, 'profiles');
    $expected = array_fill_keys(array_keys($table['profiles']), ['length' => 17, 'pattern' => '/example/', 'bank' => [0, 3], 'branch' => [3, 10]]);
    unset($expected['DE']);
    expect(readIbanProfileFixture($table, 'AT'))->toBe(['rows' => $expected])
        ->and($cache->getValue())->toBeNull();
    $requested = $damaged === null ? ['rows' => $expected] : ['error' => MissingResourceException::class, 'names_file' => true];
    expect(readIbanProfileFixture($table, 'DE'))->toBe($requested)
        ->and($cache->getValue())->toBeNull();
})->with([
    'null row' => [null],
    'scalar row' => ['broken'],
    'missing length' => [['pattern' => '/example/']],
    'wrong length type' => [['length' => '17', 'pattern' => '/example/']],
    'missing pattern' => [['length' => 17]],
    'wrong pattern type' => [['length' => 17, 'pattern' => 123]],
]);

it('refuses damaged IBAN positions without caching partial profiles', function (string $field, mixed $value): void {
    $table = exampleIbanTable();
    if ($value === 'absent') {
        unset($table['profiles']['DE'][$field]);
    } else {
        $table['profiles']['DE'][$field] = $value;
    }
    expect(readIbanProfileFixture($table, 'DE'))->toBe(['error' => MissingResourceException::class, 'names_file' => true])
        ->and((new ReflectionProperty(IbanProfiles::class, 'profiles'))->getValue())->toBeNull();
})->with([
    ['bank', 'absent'],
    ['bank', null],
    ['branch', 'absent'],
    ['branch', [0]],
    ['bank', [0, 1, 2]],
    ['bank', ['0', 1]],
    ['branch', [0, '1']],
    ['bank', [1 => 0, 2 => 1]],
    ['branch', '1-3'],
    ['bank', [-1, 2]],
    ['bank', [1, 0]],
    ['branch', [1, -1]],
    ['branch', [1, 13]],
]);

it('treats a malformed numeric-string lookup like its integer array key in damaged data', function (): void {
    $table = exampleIbanTable();
    unset($table['profiles']['DE']);
    $table['profiles'][42] = 'broken';
    expect(readIbanProfileFixture($table, '42'))->toBe(['error' => MissingResourceException::class, 'names_file' => true])
        ->and((new ReflectionProperty(IbanProfiles::class, 'profiles'))->getValue())->toBeNull();
});

it('accepts a single BBAN position at the last available offset', function (): void {
    $table = exampleIbanTable();
    $table['profiles']['DE']['branch'] = [12, 1];
    expect(readIbanProfileFixture($table, 'DE')['rows']['DE']['branch'])->toBe([12, 1]);
});
