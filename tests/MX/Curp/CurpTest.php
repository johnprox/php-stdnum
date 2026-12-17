<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\GenericInvalidReason;
use Stdnum\InputRejection;
use Stdnum\MX\Curp;
use Stdnum\MX\CurpFormat;
use Stdnum\MX\InvalidCurpException;

beforeEach(function (): void {
    expect(class_exists(Curp::class))->toBeTrue();
});

it('reads the official hypothetical and educational CURP examples without default disclosure', function (): void {
    // Mexican Clave Única de Registro de Población: SEGOB/Tlaxcala, RENAPO (2006), Secretaría de Educación de Veracruz (2008).
    foreach (['AAPR630321HDFLRC09', 'SABC560626MDFLRN09', 'AAAA000101MVZLLNA1'] as $value) {
        expect(Curp::isValid($value))->toBeTrue()->and(Curp::check($value))->toBeNull();
        foreach ([new Curp($value), Curp::parse($value), Curp::tryParse($value)] as $number) {
            expect($number)->toBeInstanceOf(SensitiveIdentifier::class)
                ->and($number->value())->toBe($value)->and($number->compact())->toBe($value)
                ->and($number->format(CurpFormat::Raw))->toBe($value)
                ->and($number->format())->toBe($number->compact())
                ->and($number->format(CurpFormat::Masked))->toBe('******************')
                ->and((string) $number)->toBe($number->compact())->and(json_encode($number))->toBe(json_encode($number->compact(), JSON_THROW_ON_ERROR))
                ->and($number->__debugInfo())->toBe([])->and(print_r($number, true))->not->toContain($value)
                ->and(unserialize(serialize($number))->compact())->toBe($number->compact())
                ->and(fn () => $number->__unserialize([]))->toThrow(LogicException::class);
        }
    }
    expect(Curp::corroboration())->toBe([Corroboration::EmbeddedDate, Corroboration::RegionTable])
        ->and(method_exists(Curp::class, 'fake'))->toBeTrue();
});

it('keeps all CURP lexical and date refusals typed and redacted', function (): void {
    $example = 'AAPR630321HDFLRC09';
    $invalid = [
        GenericInvalidReason::InvalidLength->name => [substr($example, 1), $example.'9', str_repeat('9', 128)],
        GenericInvalidReason::InvalidFormat->name => ['', strtolower($example), ' '.$example, $example."\n", 'Ñ'.substr($example, 1)],
        GenericInvalidReason::InvalidDate->name => ['000000', '631321', '630000', '630431', '630229', '010229', '420229', '630230', '630332'],
        GenericInvalidReason::InvalidComponent->name => ['ZZ', 'XX', 'CD'],
    ];
    foreach (str_split('0000AAAAAA000000!A') as $index => $char) {
        $invalid['InvalidFormat'][] = substr_replace($example, $char, $index, 1);
    }
    foreach ([1 => 'B', 10 => 'Z', 13 => 'A', 14 => 'E', 15 => 'I'] as $index => $char) {
        $invalid['InvalidFormat'][] = substr_replace($example, $char, $index, 1);
    }
    foreach ($invalid as $category => $values) {
        foreach ($values as $value) {
            $value = match ($category) {
                'InvalidDate' => substr_replace($example, $value, 4, 6),
                'InvalidComponent' => substr_replace($example, $value, 11, 2),
                default => $value,
            };
            expect(Curp::check($value)?->name)->toBe($category)
                ->and(Curp::tryParse($value))->toBeNull()->and(Curp::isValid($value))->toBeFalse();
            try {
                Curp::parse($value);
                $this->fail('Expected a typed CURP refusal');
            } catch (InvalidCurpException $error) {
                expect($error->reason->name)->toBe($category)->and($error->value)->toBe('[redacted]');
                if ($value !== '') {
                    expect($error->getMessage())->not->toContain($value);
                }
            }
        }
    }
    expect(Curp::check(str_repeat('?', 129)))->toBe(InputRejection::TooLarge);
});

it('admits the RENAPO component catalogues without constructing plausible personal keys', function (): void {
    // An impossible month keeps every probe invalid, even after replacing a character.
    $impossible = 'AAPR631321HDFLRC09';
    foreach (explode(' ', 'AS BC BS CC CL CM CS CH DF DG GT GR HG JC MC MN MS NT NL OC PL QT QR SP SL SR TC TS TL VZ YN ZS NE') as $region) {
        expect(Curp::check(substr_replace($impossible, $region, 11, 2)))->toBe(GenericInvalidReason::InvalidDate);
    }
    foreach ([1 => 'AEIOUX', 10 => 'HMX', 13 => 'BCDFGHJKLMNPQRSTVWXYZ', 16 => '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ', 17 => '0123456789'] as $index => $allowed) {
        foreach (str_split($allowed) as $char) {
            expect(Curp::check(substr_replace($impossible, $char, $index, 1)))->toBe(GenericInvalidReason::InvalidDate);
        }
    }
});

it('rejects a provably future CURP birth and accepts the reference date itself', function (): void {
    $example = 'AAAA000101MVZLLNA1';
    $before = new DateTimeImmutable('1999-12-31');
    $day = new DateTimeImmutable('2000-01-01');
    expect(Curp::check($example, now: $before))->toBe(GenericInvalidReason::InvalidDate)
        ->and(Curp::tryParse($example, now: $before))->toBeNull()
        ->and(Curp::isValid($example, now: $before))->toBeFalse()
        ->and(fn () => Curp::parse($example, now: $before))->toThrow(InvalidCurpException::class)
        ->and(Curp::check($example, now: $day))->toBeNull()
        ->and(Curp::parse($example, now: $day)->value())->toBe($example)
        ->and(Curp::check('AAPR630321HDFLRC09', now: $before))->toBeNull();
});

it('protects CURP arguments and native storage against incidental disclosure', function (): void {
    $class = new ReflectionClass(Curp::class);
    expect($class->isReadOnly())->toBeTrue()->and($class->getProperties(ReflectionProperty::IS_PUBLIC))->toBeEmpty();
    foreach (['__construct', 'parse', 'tryParse', 'check', 'isValid', 'format', '__unserialize'] as $name) {
        foreach ($class->getMethod($name)->getParameters() as $parameter) {
            expect($parameter->getAttributes(SensitiveParameter::class))->toHaveCount(1);
        }
    }
    $number = Curp::parse('AAPR630321HDFLRC09');
    $fields = (array) $number;
    expect($fields)->toHaveCount(2)->and(array_values($fields)[0])->toBeInstanceOf(SensitiveParameterValue::class);
    expect(unserialize(serialize($number)))->toEqual($number);
});

it('reads the CURP reference civil date without calling subclass overrides', function (): void {
    $reference = new class ('2000-01-01T00:01:00+14:00') extends DateTimeImmutable {
        public function format(string $format): string
        {
            throw new LogicException('Reference formatting was delegated to caller code.');
        }
    };
    $check = static fn (): ?InvalidReason => Curp::check('AAAA000101MVZLLNA1', now: $reference);
    expect($check)->not->toThrow(LogicException::class)->and($check())->toBeNull();
    expect(Curp::check('AAAA000101MVZLLNA1', now: new DateTimeImmutable('1999-12-31T23:59:00-12:00')))
        ->toBe(GenericInvalidReason::InvalidDate);
});

it('uses the twenty-first century for a nonzero CURP birth year with a letter differentiator', function (): void {
    $synthetic = 'AAAA240229MVZLLNA1';
    expect(Curp::check($synthetic, now: new DateTimeImmutable('2024-02-28')))->toBe(GenericInvalidReason::InvalidDate)
        ->and(Curp::check($synthetic, now: new DateTimeImmutable('2024-02-29')))->toBeNull();
});

it('includes the first civil day of the synthetic CURP range', function (): void {
    $first = new DateTimeImmutable('1984-02-01T00:01:00+14:00');
    $make = static fn (): Curp => Curp::fake(seed: 42, now: $first);

    expect(fn () => Curp::fake(seed: 42, now: $first->modify('-1 minute -1 second')))
        ->toThrow(InvalidArgumentException::class)
        ->and($make)->not->toThrow(InvalidArgumentException::class)
        ->and($make()->getDateCode())->toBe('840201');
});
