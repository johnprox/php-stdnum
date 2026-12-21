<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\GenericInvalidReason;
use Stdnum\Global\Gtin13;
use Stdnum\Global\Isbn10;
use Stdnum\Global\Isbn13;
use Stdnum\InputRejection;
use Stdnum\Support\Redact;

function isbnNativeFixture(): array
{
    $data = json_decode(file_get_contents(__DIR__.'/native.generated.json'), true, flags: JSON_THROW_ON_ERROR);
    expect($data['schema_version'])->toBe(1)->and($data['official_examples'])->toHaveCount(3)
        ->and($data['controls10'])->toHaveCount(11)->and($data['controls13'])->toHaveCount(10)
        ->and($data['positional10'])->toHaveCount(36)->and($data['positional13'])->toHaveCount(36)
        ->and($data['conversions'])->toHaveCount(13)->and($data['979_groups'])->toHaveCount(10);

    return $data;
}

function requireIsbn(string $class): void
{
    expect(class_exists($class))->toBeTrue();
}

function isbnIndependentSum(#[SensitiveParameter] string $raw): int
{
    $sum = 0;
    foreach (str_split($raw) as $i => $character) {
        $sum += ($character === 'X' ? 10 : (int) $character) * (strlen($raw) === 10 ? 10 - $i : ($i % 2 === 0 ? 1 : 3));
    }

    return $sum;
}

it('preserves immutable ISBN identity exact zeros and native formats', function (int $width, string $class): void {
    requireIsbn($class);
    $raw = isbnNativeFixture()['zero'.$width];
    $number = new $class($raw);
    $format = 'Stdnum\\Global\\Isbn'.$width.'Format';
    expect($number->value)->toBe($raw)->and($number->value())->toBe($raw)->and($number->compact())->toBe($raw)
        ->and((string) $number)->toBe($raw)->and(json_encode($number))->toBe('"'.$raw.'"')
        ->and($number->jsonSerialize())->toBe($raw)->and($number->format())->toBe($raw)
        ->and($number->format($format::Raw))->toBe($raw)
        ->and($number->format($format::Masked))->toBe($raw[0].str_repeat('*', $width - 2).substr($raw, -1))
        ->and($class::parse($raw)->compact())->toBe($raw)->and($class::tryParse($raw)?->compact())->toBe($raw)
        ->and($class::isValid($raw))->toBeTrue()->and($class::check($raw))->toBeNull()
        ->and($class::corroboration())->toBe([Corroboration::Checksum])
        ->and((new ReflectionClass($class))->isFinal())->toBeTrue()->and((new ReflectionClass($class))->isReadOnly())->toBeTrue()
        ->and(array_map(static fn (UnitEnum $case): string => $case->name, $format::cases()))->toBe(['Raw', 'Masked']);
    foreach (['getCountry', 'country', 'registrationGroup', 'publisher', 'registrant', 'getTitle', 'isAssigned', 'isRegistered', 'isIssued', 'verify', 'hyphenate'] as $method) {
        expect(method_exists($class, $method))->toBeFalse();
    }
    if ($number instanceof Isbn13) {
        expect($number->toGtin13())->toEqual(Gtin13::parse($raw));
    } else {
        expect(method_exists($number, 'toGtin13'))->toBeFalse();
    }
})->with([[10, Isbn10::class], [13, Isbn13::class]]);

it('checks every ISBN10 control including terminal X with the full historical orientation', function (): void {
    requireIsbn(Isbn10::class);
    $fixture = isbnNativeFixture();
    foreach (array_merge($fixture['controls10'], array_map(static fn (string $value): array => ['value' => $value], $fixture['positional10'])) as $row) {
        $value = $row['value'];
        expect(isbnIndependentSum($value) % 11)->toBe(0)->and(Isbn10::check($value))->toBeNull();
        foreach (str_split('0123456789X') as $other) {
            if ($other !== substr($value, -1)) {
                expect(Isbn10::check(substr($value, 0, -1).$other))->toBe(GenericInvalidReason::InvalidChecksum);
            }
        }
    }
    $terminal = $fixture['controls10'][10]['value'];
    expect(substr($terminal, -1))->toBe('X')->and(Isbn10::parse(strtolower($terminal))->compact())->toBe($terminal);
    foreach (range(0, 8) as $position) {
        $bad = substr_replace($fixture['zero10'], 'X', $position, 1);
        expect(Isbn10::check($bad))->toBe(GenericInvalidReason::InvalidFormat)
            ->and(Isbn10::check(strtolower($bad)))->toBe(GenericInvalidReason::InvalidFormat);
    }
});

it('checks every ISBN13 control with independent left one three orientation', function (): void {
    requireIsbn(Isbn13::class);
    $fixture = isbnNativeFixture();
    foreach (array_merge($fixture['controls13'], array_map(static fn (string $value): array => ['value' => $value], $fixture['positional13'])) as $row) {
        $value = $row['value'];
        expect(isbnIndependentSum($value) % 10)->toBe(0)->and(Isbn13::check($value))->toBeNull();
        foreach (str_split('0123456789') as $other) {
            if ($other !== substr($value, -1)) {
                expect(Isbn13::check(substr($value, 0, -1).$other))->toBe(GenericInvalidReason::InvalidChecksum);
            }
        }
    }
});

it('replays exact competent bibliographic and ISBN Agency illustrations', function (): void {
    foreach (isbnNativeFixture()['official_examples'] as $row) {
        $class = $row['width'] === 10 ? Isbn10::class : Isbn13::class;
        requireIsbn($class);
        expect($class::parse($row['value'])->compact())->toBe($row['value'])
            ->and(isbnIndependentSum($row['value']) % ($row['width'] === 10 ? 11 : 10))->toBe(0);
    }
});

it('qualifies ISBN13 prefix family independently of GTIN checksum', function (): void {
    requireIsbn(Isbn13::class);
    foreach (isbnNativeFixture()['prefixes'] as $row) {
        expect(isbnIndependentSum($row['value']) % 10)->toBe(0)->and(Gtin13::isValid($row['value']))->toBeTrue()
            ->and(Isbn13::check($row['value']))->toBe($row['isbn'] ? null : GenericInvalidReason::InvalidComponent);
    }
});

it('excludes 9790 ISMN while explicitly accepting unqualified remaining structural groups', function (): void {
    requireIsbn(Isbn13::class);
    foreach (isbnNativeFixture()['979_groups'] as $row) {
        expect(Gtin13::isValid($row['value']))->toBeTrue()
            ->and(Isbn13::check($row['value']))->toBe($row['isbn'] ? null : GenericInvalidReason::InvalidComponent);
    }
    $ismn = isbnNativeFixture()['ismn']['value'];
    expect(isbnIndependentSum($ismn) % 10)->toBe(0)->and(Gtin13::isValid($ismn))->toBeTrue()
        ->and(Isbn13::check($ismn))->toBe(GenericInvalidReason::InvalidComponent);
    foreach (isbnNativeFixture()['unallocated_policy'] as $value) {
        expect(Isbn13::check($value))->toBeNull();
    }
});

it('normalizes only bounded ASCII separators without inferring official group boundaries', function (int $width, string $class): void {
    requireIsbn($class);
    $raw = isbnNativeFixture()['zero'.$width];
    foreach ([str_split($raw), [substr($raw, 0, 2), substr($raw, 2, 1), substr($raw, 3)]] as $groups) {
        foreach ([' ', '-'] as $separator) {
            expect($class::parse(implode($separator, $groups))->compact())->toBe($raw);
        }
    }
    foreach ([" \t\r\n\v\f".$raw."\f\v\n\r\t ", str_repeat(' ', 128 - $width).$raw, $raw[0].'-'.substr($raw, 1, 2).' '.substr($raw, 3)] as $input) {
        expect($class::parse($input)->compact())->toBe($raw);
    }
    if ($width === 10) {
        $x = isbnNativeFixture()['controls10'][10]['value'];
        expect($class::parse(substr($x, 0, -1).'-x')->compact())->toBe($x);
    }
})->with([[10, Isbn10::class], [13, Isbn13::class]]);

it('rejects malformed ISBN text with exact reason precedence and original input bound', function (int $width, string $class): void {
    requireIsbn($class);
    $raw = isbnNativeFixture()['zero'.$width];
    $exceptionClass = 'Stdnum\\Global\\InvalidIsbn'.$width.'Exception';
    $cases = [
        ['', GenericInvalidReason::InvalidFormat], [' ', GenericInvalidReason::InvalidFormat],
        ['0', GenericInvalidReason::InvalidLength], [$raw.'0', GenericInvalidReason::InvalidLength], [substr($raw, 1), GenericInvalidReason::InvalidLength],
        [$raw[0].'--'.substr($raw, 1), GenericInvalidReason::InvalidFormat], [$raw[0].'  '.substr($raw, 1), GenericInvalidReason::InvalidFormat],
        [$raw[0].'- '.substr($raw, 1), GenericInvalidReason::InvalidFormat], [$raw[0]."\t".substr($raw, 1), GenericInvalidReason::InvalidFormat],
        ['-'.$raw, GenericInvalidReason::InvalidFormat], [$raw.'-', GenericInvalidReason::InvalidFormat], ['ISBN '.$raw, GenericInvalidReason::InvalidFormat],
        [$raw[0].'.'.substr($raw, 1), GenericInvalidReason::InvalidFormat], [$raw[0].'/'.substr($raw, 1), GenericInvalidReason::InvalidFormat],
        ['A'.substr($raw, 1), GenericInvalidReason::InvalidFormat], ['x'.substr($raw, 1), GenericInvalidReason::InvalidFormat],
        ["\0".$raw, GenericInvalidReason::InvalidFormat], ["\u{00A0}".$raw, GenericInvalidReason::InvalidFormat],
        [$raw[0]."\u{2010}".substr($raw, 1), GenericInvalidReason::InvalidFormat],
        [substr($raw, 0, -1)."\u{FF10}", GenericInvalidReason::InvalidFormat], [substr($raw, 0, -1)."\u{0660}", GenericInvalidReason::InvalidFormat],
        [substr($raw, 0, -1)."\u{03A7}", GenericInvalidReason::InvalidFormat],
        [str_repeat(' ', 129 - $width).$raw, InputRejection::TooLarge], [str_repeat('-', 129), InputRejection::TooLarge],
        [substr($raw, 0, -1).(((int) substr($raw, -1) + 1) % 10), GenericInvalidReason::InvalidChecksum],
    ];
    if ($width === 13) {
        $cases[] = [substr($raw, 0, -1).'X', GenericInvalidReason::InvalidFormat];
    }
    foreach ($cases as [$input, $reason]) {
        expect($class::check($input))->toBe($reason)->and($class::isValid($input))->toBeFalse()->and($class::tryParse($input))->toBeNull();
        foreach (['constructor', 'parse'] as $entry) {
            try {
                $entry === 'constructor' ? new $class($input) : $class::parse($input);
                test()->fail('Malformed ISBN must throw its exact native exception.');
            } catch (Throwable $error) {
                expect($error::class)->toBe($exceptionClass)->and($error->reason)->toBe($reason)
                    ->and($error->value)->toBe(Redact::label($input))->and($error->getPrevious())->toBeNull();
                if (strlen($input) > 3) {
                    expect($error->getMessage())->not->toContain($input);
                }
            }
        }
    }
})->with([[10, Isbn10::class], [13, Isbn13::class]]);

it('performs only explicit independently frozen 978 conversions with replacement controls', function (): void {
    requireIsbn(Isbn10::class);
    requireIsbn(Isbn13::class);
    foreach (isbnNativeFixture()['conversions'] as $row) {
        $ten = Isbn10::parse($row['isbn10']);
        $thirteen = Isbn13::parse($row['isbn13']);
        expect($ten->toIsbn13()::class)->toBe(Isbn13::class)->and($ten->toIsbn13()->compact())->toBe($row['isbn13'])
            ->and($thirteen->toIsbn10()::class)->toBe(Isbn10::class)->and($thirteen->toIsbn10()->compact())->toBe($row['isbn10'])
            ->and(Isbn10::check($row['isbn13']))->toBe(GenericInvalidReason::InvalidLength)
            ->and(Isbn13::check($row['isbn10']))->toBe(str_ends_with($row['isbn10'], 'X') ? GenericInvalidReason::InvalidFormat : GenericInvalidReason::InvalidLength)
            ->and(isbnIndependentSum($ten->toIsbn13()->compact()) % 10)->toBe(0)
            ->and(isbnIndependentSum($thirteen->toIsbn10()->compact()) % 11)->toBe(0);
    }
});

it('returns no historical ISBN10 counterpart for every accepted 979 group', function (): void {
    requireIsbn(Isbn13::class);
    foreach (isbnNativeFixture()['979_groups'] as $row) {
        if ($row['isbn']) {
            expect(Isbn13::parse($row['value'])->toIsbn10())->toBeNull();
        }
    }
});

it('protects native ISBN validation and conversion type errors with raw trace arguments enabled', function (int $width, string $class): void {
    requireIsbn($class);
    $oldArgs = ini_set('zend.exception_ignore_args', '0');
    $oldLength = ini_set('zend.exception_string_param_max_len', '1000000');
    $marker = 'private-isbn-marker-734921';
    try {
        foreach (['__construct', 'parse', 'tryParse', 'isValid', 'check'] as $method) {
            expect((new ReflectionMethod($class, $method))->getParameters()[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
            try {
                $method === '__construct' ? new $class([$marker]) : $class::$method([$marker]);
                test()->fail('Native ISBN must refuse wrongly typed values.');
            } catch (TypeError $error) {
                $frames = array_values(array_filter($error->getTrace(), static fn (array $frame): bool => ($frame['class'] ?? '') === $class));
                expect($frames)->not->toBeEmpty()->and((string) $error)->not->toContain($marker);
                foreach ($frames as $frame) {
                    expect($frame['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
                }
            }
        }
        $raw = isbnNativeFixture()['zero'.$width];
        $wrong = substr($raw, 0, -1).(((int) substr($raw, -1) + 1) % 10);
        try {
            $class::parse(' '.$wrong.' ');
            test()->fail('Wrong control must throw.');
        } catch (Stdnum\InvalidNumberException $error) {
            expect((string) $error)->not->toContain($wrong);
            foreach ($error->getTrace() as $frame) {
                if (str_starts_with($frame['class'] ?? '', 'Stdnum\\') && ($frame['args'] ?? []) !== []) {
                    expect($frame['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
                }
            }
        }
    } finally {
        ini_set('zend.exception_ignore_args', $oldArgs);
        ini_set('zend.exception_string_param_max_len', $oldLength);
    }
})->with([[10, Isbn10::class], [13, Isbn13::class]]);
