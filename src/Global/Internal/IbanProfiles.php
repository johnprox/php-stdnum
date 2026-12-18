<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global\Internal;

use Stdnum\MissingResourceException;
use Stdnum\Support\BundledData;

/**
 * @internal Minimal SWIFT 103 national format facts. Ranges are BBAN offsets and lengths.
 *
 * @phpstan-type IbanProfile array{length: int, pattern: string, bank: array{int, int}, branch: array{int, int}|null}
 */
final class IbanProfiles
{
    private const string PATH = __DIR__.'/../../../resources/bank/iban-profiles.generated.php';

    /** @var array<array-key, IbanProfile>|null */
    private static ?array $profiles = null;

    /** @return IbanProfile|null */
    public static function forCountry(#[\SensitiveParameter] string $country): ?array
    {
        $profiles = self::$profiles ?? self::load(BundledData::table(self::PATH), $country);

        return $profiles[$country] ?? null;
    }

    /**
     * @param  array<mixed>  $data
     * @return array<array-key, IbanProfile>
     */
    private static function load(#[\SensitiveParameter] array $data, #[\SensitiveParameter] string $country): array
    {
        $profiles = $data['profiles'] ?? null;
        if (($data['release'] ?? null) !== 103 || ($data['published'] ?? null) !== '2026-09-17'
            || ! is_array($profiles) || count($profiles) !== 89) {
            throw new MissingResourceException(self::PATH);
        }

        $rows = [];
        $complete = true;
        foreach ($profiles as $code => $profile) {
            if (! is_array($profile) || ! is_int($profile['length'] ?? null) || ! is_string($profile['pattern'] ?? null)
                || ! self::validRange($profile['bank'] ?? null, $profile['length'])
                || ! array_key_exists('branch', $profile)
                || ($profile['branch'] !== null && ! self::validRange($profile['branch'], $profile['length']))) {
                // A damaged row only affects its own lookup. Retry the table on the next call.
                if ((string) $code === $country && $profile !== null) {
                    throw new MissingResourceException(self::PATH);
                }
                $complete = false;

                continue;
            }
            $rows[$code] = [
                'length' => $profile['length'],
                'pattern' => $profile['pattern'],
                'bank' => $profile['bank'],
                'branch' => $profile['branch'],
            ];
        }
        if ($complete) {
            self::$profiles = $rows;
        }

        return $rows;
    }

    /** @phpstan-assert-if-true =array{int, int} $range */
    private static function validRange(#[\SensitiveParameter] mixed $range, #[\SensitiveParameter] int $ibanLength): bool
    {
        return is_array($range) && array_is_list($range) && count($range) === 2
            && is_int($range[0]) && $range[0] >= 0
            && is_int($range[1]) && $range[1] > 0
            && $range[0] + $range[1] <= $ibanLength - 4;
    }
}
