<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Integration;

use Closure;
use DateTimeImmutable;
use InvalidArgumentException;
use LogicException;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionType;
use ReflectionUnionType;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\Validator;
use Stdnum\InvalidNumberException;
use Stdnum\Registry\Registry;
use Stdnum\Semantic\PersonalRequirements;
use UnitEnum;

/**
 * Immutable, framework-free bridge to one allowlisted native parser.
 * Only trusted configuration is retained; inputs and parsed objects are not.
 *
 * @internal
 */
final readonly class IdentifierCodec
{
    public string $id;

    /** @var class-string<Validator> */
    public string $class;

    /** @var array<string, mixed> */
    private array $options;

    private Closure $parser;

    private Closure $checker;

    /**
     * @param array<array-key, mixed> $options Native named parser options; numeric keys are refused.
     *
     * A separate reference clock is ignored by a non-temporal type; a native
     * `now` option is valid only when the selected parser declares it.
     */
    public function __construct(
        string $type,
        #[\SensitiveParameter] array $options = [],
        ?DateTimeImmutable $now = null,
        #[\SensitiveParameter] private ?PersonalRequirements $requirements = null,
    ) {
        if ($requirements !== null) {
            if ($now !== null) {
                throw new InvalidArgumentException('Use the personal requirements reference as the only clock.');
            }
            $now = $requirements->reference();
        }
        $entry = Registry::resolve($type);
        $class = $entry['class'];
        if (! is_a($class, Validator::class, true)) {
            throw new LogicException('The registered identifier does not implement the core contract.');
        }
        $this->id = $entry['id'];
        $this->class = $class;
        $parse = new ReflectionMethod($class, 'parse');
        if (! $parse->isPublic() || ! $parse->isStatic()) {
            throw new LogicException('The registered identifier parser must be public and static.');
        }
        $parameters = $parse->getParameters();
        if ($parameters === [] || $parameters[0]->getName() !== 'value' || (string) $parameters[0]->getType() !== 'string') {
            throw new LogicException('The registered identifier parser has an unsupported value contract.');
        }
        $allowed = [];
        foreach (array_slice($parameters, 1) as $parameter) {
            if (! $parameter->isOptional() || $parameter->isVariadic() || $parameter->isPassedByReference()) {
                throw new LogicException('The registered identifier parser has an unsupported required option.');
            }
            $allowed[$parameter->getName()] = $parameter->getType();
        }
        foreach ($options as $name => $value) {
            if (! is_string($name) || ! array_key_exists($name, $allowed) || ! self::matches($value, $allowed[$name])) {
                throw new InvalidArgumentException('Unknown or incorrectly typed native identifier parser option.');
            }
        }
        if ($now !== null && array_key_exists('now', $allowed)) {
            if (array_key_exists('now', $options)) {
                throw new InvalidArgumentException('Supply the identifier reference clock only once.');
            }
            $options['now'] = $now;
        }
        $this->options = $options;
        $this->parser = $parse->getClosure();
        $checker = [$class, 'check'];
        if (! is_callable($checker)) {
            throw new LogicException('The registered identifier has no callable check operation.');
        }
        $this->checker = Closure::fromCallable($checker);
    }

    /** Parse a string, or revalidate an exact matching object's canonical value. */
    public function parse(#[\SensitiveParameter] mixed $value): Validator
    {
        if (is_object($value)) {
            if ($value::class !== $this->class) {
                $registered = $value instanceof Validator && in_array($value::class, array_column(Registry::all(), 'class'), true);
                throw new InputTypeException($registered ? 'wrong_identifier_type' : 'invalid_type');
            }
            if (! $value instanceof Validator) {
                throw new LogicException('The registered object does not implement the core contract.');
            }
            $value = $value->compact();
        }
        if (! is_string($value)) {
            throw new InputTypeException('invalid_type');
        }
        $parsed = ($this->parser)($value, ...$this->options);
        if (! $parsed instanceof Validator || $parsed::class !== $this->class) {
            throw new LogicException('The registered parser returned an incompatible identifier.');
        }

        return $parsed;
    }

    /** Context only applies here. Parsing, persistence and the native check retain their original contracts. */
    public function failureCode(#[\SensitiveParameter] mixed $value): ?string
    {
        try {
            $identifier = $this->parse($value);
        } catch (InvalidNumberException $exception) {
            return ReasonCode::for($exception->reason);
        } catch (InputTypeException $exception) {
            return $exception->reason;
        }

        return $this->requirements?->failure($identifier)?->value;
    }

    /** The native reason probe, with the same validated options as parse(). */
    public function check(#[\SensitiveParameter] string $value): ?InvalidReason
    {
        $reason = ($this->checker)($value, ...$this->options);
        if ($reason !== null && ! $reason instanceof InvalidReason) {
            throw new LogicException('The registered check operation returned an incompatible reason.');
        }

        return $reason;
    }

    /** Trusted options are type checked without coercion or callable execution. */
    private static function matches(#[\SensitiveParameter] mixed $value, ?ReflectionType $type): bool
    {
        if ($type === null || (is_object($value) && is_callable($value))) {
            return false;
        }
        if ($value === null) {
            return $type->allowsNull();
        }
        if ($type instanceof ReflectionUnionType) {
            foreach ($type->getTypes() as $member) {
                if (self::matches($value, $member)) {
                    return true;
                }
            }

            return false;
        }
        if (! $type instanceof ReflectionNamedType) {
            return false;
        }
        $name = $type->getName();
        if ($type->isBuiltin()) {
            return match ($name) {
                'bool' => is_bool($value),
                'int' => is_int($value),
                'float' => is_float($value),
                'string' => is_string($value) && ! str_contains($value, '::') && ! function_exists($value),
                default => false,
            };
        }

        return ($value instanceof DateTimeImmutable || $value instanceof UnitEnum) && $value instanceof $name;
    }
}
