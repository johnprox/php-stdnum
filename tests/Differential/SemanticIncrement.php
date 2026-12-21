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
    /**
     * Public properties on registered types and the framework-independent API
     * surrounding them. Each comparison child reflects its own source tree.
     */
    public static function surface(string $root, array $registered): array
    {
        $extra = [];
        foreach (['', 'Contract/', 'Semantic/'] as $directory) {
            foreach (glob($root.'/src/'.$directory.'*.php') as $path) {
                $class = 'Stdnum\\'.str_replace('/', '\\', $directory).basename($path, '.php');
                $type = new \ReflectionClass($class);
                if ($type->getFileName() !== $path) {
                    throw new \RuntimeException('Public API reflection resolved a foreign source file.');
                }
                $extra[] = $class;
            }
        }
        $surface = [];
        foreach ([...$registered, ...$extra] as $class) {
            $type = new \ReflectionClass($class);
            $row = [];
            foreach ($type->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
                $row['properties'][$property->getName()] = [$property->getModifiers(), (string) $property->getType(),
                    $property->hasDefaultValue(), $property->getDefaultValue()];
            }
            if (in_array($class, $extra, true)) {
                $row['interfaces'] = $type->getInterfaceNames();
                sort($row['interfaces'], SORT_STRING);
                foreach ($type->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                    $row['methods'][$method->getName()] = self::signature($method, false);
                }
                if (isset($row['methods'])) {
                    ksort($row['methods']);
                }
            }
            $surface[$class] = $row;
        }

        return $surface;
    }

    /** Parameter attributes are checked for registered classes, including their declared sensitive inputs. */
    public static function signature(ReflectionMethod $method, bool $attributes = true): array
    {
        $parameters = [];
        foreach ($method->getParameters() as $parameter) {
            $default = $parameter->isDefaultValueAvailable()
                ? ($parameter->isDefaultValueConstant() ? $parameter->getDefaultValueConstantName() : $parameter->getDefaultValue()) : null;
            $parameters[] = [$parameter->getName(), (string) $parameter->getType(), $default,
                $parameter->isOptional(), $parameter->isVariadic(), $parameter->isPassedByReference(),
                $attributes ? array_map(static fn (\ReflectionAttribute $attribute): array => [$attribute->getName(), $attribute->getArguments()], $parameter->getAttributes()) : []];
        }

        return [$method->getModifiers(), (string) $method->getReturnType(), $method->returnsReference(), $parameters];
    }

    /** Permit explicit typed operations while preserving each captured interface list and method signature. */
    public static function methodsOnly(array $before, array $interfaces, ?array $after, ?array $newInterfaces, ?string $class = null): bool
    {
        if ($after === null || $interfaces !== $newInterfaces || $before !== array_intersect_key($after, $before)) {
            return false;
        }
        foreach (array_diff_key($after, $before) as $name => [$modifiers, $returnType, $byReference, $parameters]) {
            if ($class === \Stdnum\Global\Imei::class && $name === '__debugInfo'
                && [$modifiers, $returnType, $byReference, $parameters] === [ReflectionMethod::IS_PUBLIC, 'array', false, []]) {
                continue;
            }
            if (! in_array($modifiers, [ReflectionMethod::IS_PUBLIC, ReflectionMethod::IS_PUBLIC | ReflectionMethod::IS_STATIC], true)
                || ! preg_match('/^[a-z][a-zA-Z0-9]*$/D', $name) || preg_match('/^(get|is|has|can)/', $name)
                || in_array($returnType, ['', 'void', 'never'], true) || $byReference) {
                return false;
            }
            foreach ($parameters as [, $type, , , , $reference]) {
                if ($type === '' || $reference) {
                    return false;
                }
            }
        }

        return true;
    }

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

    /** Keep every old option. Allow only the documented corrections to unchanged generators. */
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
                // Preserve both sides of each measured correction. Other fields,
                // option types and unlisted rows remain byte-for-byte comparable.
                $corrected = match ($row['id'] ?? '') {
                    'cz.vat' => ['one date draw unless explicit; one sex draw unless explicit; finite suffix candidate draw', 'Draw sex, then date, skipping each supplied option. Draw one suffix from the admissible set.'],
                    'se.personnummer', 'se.samordningsnummer' => ['one date draw unless explicit;one sex draw unless explicit;one parity serial draw', 'Draw sex, then date, skipping each supplied option. Draw one serial of the selected parity.'],
                    default => null,
                };
                if ($corrected !== null && $row['rng']['local_draws'] === $corrected[0] && $next['rng']['local_draws'] === $corrected[1]) {
                    $before['rows'][$index]['rng']['local_draws'] = $corrected[1];
                }
                if (($row['id'] ?? null) === 'tz.nin'
                    && $row['construction_subset'] === 'BRELA layout with a February 1984 birthday, Msasani postcode 14111, five sequence positions and two terminal digits.'
                    && $next['construction_subset'] === 'February 1984 date, then Msasani postcode 14111, five sequence positions and two terminal digits. The library chooses the postcode position.') {
                    $before['rows'][$index]['construction_subset'] = $next['construction_subset'];
                }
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
