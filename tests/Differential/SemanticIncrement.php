<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Differential;

use ReflectionMethod;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesBirthDateCandidates;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\SemanticExtractor;

/** Optional comparison for the same registry with new semantics and native generation options. */
final class SemanticIncrement
{
    public static function preserved(array $before, array $interfaces, ?array $after, ?array $newInterfaces): bool
    {
        if ($after === null || $newInterfaces === null || array_diff($interfaces, $newInterfaces) !== []
            || array_diff($newInterfaces, $interfaces, [SemanticExtractor::class, EncodesBirthDate::class, EncodesBirthDateCandidates::class, EncodesSex::class]) !== []) {
            return false;
        }
        foreach (array_diff_key($after, $before) as $name => $method) {
            if (!preg_match('/^[a-z][a-zA-Z0-9]*$/D', $name) || preg_match('/^(get|is|has|can)[A-Z]/', $name) || $method[0] !== ReflectionMethod::IS_PUBLIC || in_array($method[1], ['', 'void', 'never'], true) || $method[2]) {
                return false;
            }
        }
        if (isset($before['fake'], $after['fake'])) {
            $count = count($before['fake'][3]);
            $extra = array_splice($after['fake'][3], $count);
            foreach ($extra as [$name, $type, $default, $optional, $variadic, $reference]) {
                if (!in_array($name, ['birthDate', 'sex', 'minAge', 'maxAge'], true)
                    || !str_starts_with($type, '?') || !$optional || $default !== null || $variadic || $reference) {
                    return false;
                }
            }
        }

        return $before === array_intersect_key($after, $before);
    }

    /** Keep every old option. Only extended generators can revise their draw and clock descriptions. */
    public static function metadata(array $before, array $after, array $catalog): bool
    {
        foreach ($before['rows'] as $index => $row) {
            $next = $after['rows'][$index] ?? null;
            $params = $catalog['methods'][$row['class']]['fake'][3] ?? [];
            $expected = array_map(static fn (array $p): array => ['name' => $p[0], 'type' => $p[1], 'optional' => $p[3]], $params);
            if ($next === null || $next['options'] !== $expected) {
                return false;
            }
            if ($row['options'] === $expected) {
                continue;
            }
            if (! $row['fakeable'] || count($expected) <= count($row['options'])
                || array_slice($expected, 0, count($row['options'])) !== $row['options']) {
                return false;
            }
            $before['rows'][$index]['options'] = $expected;
            $before['rows'][$index]['rng']['local_draws'] = $next['rng']['local_draws'];
            if ($row['clock']['policy'] === 'CIVIL_DATE_DRAW' && $next['clock']['policy'] === 'CIVIL_DATE') {
                $before['rows'][$index]['clock'] = $next['clock'];
            }
        }

        return $before === $after;
    }
}
