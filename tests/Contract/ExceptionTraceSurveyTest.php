<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Tests\Contract\InvalidInputs;
use Stdnum\Tests\Contract\TraceSurvey;

/*
 * Package frames redact identifier arguments for validation and runtime exceptions.
 *
 * With zend.exception_ignore_args=0 PHP keeps every argument of every frame of an
 * exception's trace — the ones a function declares and the ones its caller passes beyond
 * them. A parameter of the library that receives the identifier, a part of it, a value
 * decoded from it, or an object or closure that holds one (Laravel's validator, which holds
 * the request) is #[\SensitiveParameter], so PHP keeps a SensitiveParameterValue there
 * instead. This test runs the trace survey in fresh processes, registry-driven, and requires
 * that no argument of a frame of the library carry a part of the input, for:
 *
 *  - validation: every exception every throwing entry point of every registered type
 *    raises for the representative invalid inputs;
 *  - faults: every entry point of every type, detect() and the CNP functions, with each
 *    data file of a temporary copy of the library missing, unreadable, not a table,
 *    unparsable, or of the wrong shape — MissingResourceException, ParseError, TypeError
 *    and the ErrorException an error handler makes of a warning;
 *  - vies: Vies::verify() with an injected PSR-18 client, PSR-17 factory or PSR-7 stream
 *    that throws, and a PSR-16 store whose exception reaches the application's observer;
 *  - boundary: every entry point given a value of the wrong type (TypeError);
 *  - helpers: direct string probes of concrete, locally declared static methods of any
 *    visibility under Algorithm, Support and Internal, excluding BundledData.
 *    The first parameter must have named type string and the survey must supply
 *    any other required arguments. Check entry and inspect exceptions, including
 *    those from broken preconditions. Also probe modDecimalString separately;
 *  - entries: an instrumented copy of the library in which every function reads the frame
 *    it was entered with — the trace an exception created there would carry — through every
 *    entry point, detect(), the CNP functions, VIES, and the Laravel and Symfony adapters
 *    called by the real frameworks. There, an argument a caller passes beyond the ones the
 *    function declares is a finding whatever it holds: only a declared parameter can be
 *    marked. The Laravel HTTP host also checks the resource collection mapper’s
 *    arguments using the same frame and input inspection.
 *
 * "A part of the input" is what TraceSurvey::carried() finds: two or more letters or
 * digits of the input (as written, compacted, without its prefix, its digits, a Codice
 * Fiscale's de-omocodised form), an integer of two or more of its digits or a year ending in
 * two of them, a calendar date other than the reference instant — inside arrays, enums,
 * objects and closures (the object one is bound to, the variables it uses), as deep as they
 * go. It does not find a single character, a boolean or an enum case decoded from the
 * input; the parameters that hold one were found by the survey of 2026-11-04, by variation
 * with the input, and are marked. The arguments listed in TraceSurvey::NOT_THE_INPUT are not
 * read for a part of the input; each must be the same for every input on its code path,
 * which the last case proves. Frames of PHP's own functions, of the application, of a
 * framework and of an injected client are not the library's and are not read.
 */

/**
 * Every scenario's report, computed once: the six run at the same time, each in its own
 * process, three of them against temporary copies of the library that are then removed.
 *
 * @return array<string, array<string, mixed>>
 */
function exceptionTraceSurveyReports(): array
{
    static $reports = null;
    if ($reports !== null) {
        return $reports;
    }
    $root = dirname(__DIR__, 2);
    // Letters only, so no path the survey reads can share digits with an input.
    $work = sys_get_temp_dir().'/stdnum-trace-survey-'.strtr(bin2hex(random_bytes(6)), '0123456789', 'ghijklmnop');
    $plain = $work.'/plain';
    $instrumented = $work.'/instrumented';
    $libraries = ['validation' => $root, 'faults' => $plain, 'vies' => $root, 'boundary' => $root, 'helpers' => $instrumented, 'entries' => $instrumented];
    $reports = [];
    try {
        TraceSurvey::copyLibrary($root, $plain, false);
        $probes = TraceSurvey::copyLibrary($root, $instrumented, true);
        $running = [];
        foreach ($libraries as $scenario => $library) {
            $process = proc_open(
                [
                    PHP_BINARY,
                    // A fresh PHP process may otherwise omit engine deprecations.
                    '-d', 'error_reporting=-1',
                    '-d', 'zend.exception_ignore_args=0',
                    // php.ini-production sets 0, which shows every string argument as '...'.
                    '-d', 'zend.exception_string_param_max_len=1000000',
                    '-d', 'memory_limit=1G',
                    __DIR__.'/trace-survey.php', $root, $library, $scenario,
                ],
                [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
            );
            if (! is_resource($process)) {
                throw new RuntimeException('could not start a PHP process');
            }
            $running[$scenario] = [$process, $pipes];
        }
        foreach ($running as $scenario => [$process, $pipes]) {
            $out = (string) stream_get_contents($pipes[1]);
            $err = (string) stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $status = proc_close($process);
            $report = json_decode($out, true);
            // The real path now: the copies are gone by the time a test reads the report.
            $library = (string) realpath($libraries[$scenario]);
            $reports[$scenario] = is_array($report)
                ? ['status' => $status, 'library' => $library, ...$report]
                : ['status' => $status, 'library' => $library, 'error' => $err.$out];
        }
        $reports['entries']['probes'] = $probes;
        $diagnostic = exceptionTraceSurveyDiagnostic($reports);
        if ($diagnostic !== '') {
            trigger_error($diagnostic, E_USER_DEPRECATED);
        }
    } finally {
        if (is_dir($work)) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($work, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
            foreach ($files as $file) {
                $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
            }
            rmdir($work);
        }
    }

    return $reports;
}

/**
 * Children cannot emit PHPUnit events directly. Pest can show only one
 * deprecation per test, so relay all scenarios and sources in one message.
 */
function exceptionTraceSurveyDiagnostic(array $reports): string
{
    $diagnostics = [];
    foreach ($reports as $scenario => $report) {
        foreach ($report['deprecations'] ?? [] as $location => $count) {
            $diagnostics[] = "Trace survey ($scenario) $location × $count";
        }
    }

    return implode(PHP_EOL, $diagnostics);
}

/** The checks every scenario shares: it ran, against the library it was meant to, and every control is found. */
function exceptionTraceSurvey(string $scenario): array
{
    $report = exceptionTraceSurveyReports()[$scenario];
    expect($report['error'] ?? null)->toBeNull()
        ->and($report['status'])->toBe(0)
        ->and($report['exception_ignore_args'])->toBe('0')
        // Inspect classes from the installation being tested.
        ->and($report['executes'])->toStartWith($report['library'].'/src/')
        // The controls: an unmarked argument holding characters 5-8 of an input is found —
        // as the argument, as one its function does not declare, in a closure's bound object
        // and in a variable a closure uses, twelve arrays and objects deep, and after 500
        // other elements.
        ->and(array_keys($report['controls']))->toBe(['argument', 'undeclared', 'bound closure', 'used variable', 'deep', 'far', ...($scenario === 'entries' ? ['undeclared, counted'] : [])]);
    foreach (['argument', 'undeclared', 'bound closure', 'used variable', 'deep', 'far'] as $control) {
        expect($report['controls'][$control])->toBeString()->toEndWith('characters 5-8 of the input (as written)');
    }
    expect($report['controls']['bound closure'])->toStartWith('a closure bound to ')
        ->and($report['controls']['used variable'])->toStartWith('a closure whose $part holds ')
        ->and(substr_count($report['controls']['deep'], ' holding '))->toBe(12);
    if ($scenario === 'entries') {
        // The probe's count: a library function entered with an argument it does not declare.
        expect($report['controls']['undeclared, counted'])->toBe(['Stdnum\\TraceSurveyControl\\entered@0']);
    }

    return $report;
}

it('keeps the input out of the trace of every validation exception', function (): void {
    $report = exceptionTraceSurvey('validation');

    expect($report['findings'])->toBe([])
        ->and(array_sum($report['thrown']))->toBeGreaterThanOrEqual(17_000)
        ->and($report['redacted'])->toBeGreaterThanOrEqual(array_sum($report['thrown']));
});

it('keeps the input out of the trace when a data file of the library is damaged', function (): void {
    $report = exceptionTraceSurvey('faults');

    expect($report['findings'])->toBe([])
        ->and($report['faults'])->toHaveCount(count(TraceSurvey::FAULTS) * count(TraceSurvey::FAULT_MODES))
        ->and($report['thrown'])->toHaveKeys([Stdnum\MissingResourceException::class, ParseError::class, TypeError::class]);
    foreach ($report['faults'] as $fault => $result) {
        // A mode-000 file stays readable to root; every other fault must reach the caller.
        if ($result['effective']) {
            expect($result['thrown'])->toBeGreaterThan(0, "{$fault} reached no exception");
        }
    }
});

it('keeps the input out of the trace when an injected VIES client, factory, stream or store fails', function (): void {
    $report = exceptionTraceSurvey('vies');

    expect($report['findings'])->toBe([])
        ->and($report['thrown'])->toHaveKeys([RuntimeException::class, TypeError::class, InvalidArgumentException::class, 'observed '.RuntimeException::class]);
});

it('keeps the input out of the trace when an entry point is given a value of the wrong type', function (): void {
    $report = exceptionTraceSurvey('boundary');

    expect($report['findings'])->toBe([])
        ->and($report['thrown'][TypeError::class] ?? 0)->toBeGreaterThanOrEqual(1_800);
});

it('selects only static helper bodies and reaches them even when they throw', function (): void {
    $fixture = new class () {
        public static array $entered = [];

        public static function external(string $input): void
        {
            self::$entered[] = __FUNCTION__;
        }

        private static function internal(string $input): never
        {
            self::$entered[] = __FUNCTION__;
            throw new ReflectionException('from inside the helper');
        }

        public function instance(string $input): void
        {
            self::$entered[] = __FUNCTION__;
        }
    };

    $selected = [];
    foreach (TraceSurvey::helperMethods($fixture::class) as $method) {
        $selected[] = $method->getName();
        try {
            $method->invoke(null, 'probe');
        } catch (ReflectionException $error) {
            expect($error->getMessage())->toBe('from inside the helper');
        }
    }
    expect($selected)->toEqualCanonicalizing(['external', 'internal'])
        ->and($fixture::$entered)->toBe($selected);
});

it('keeps the input out of the trace when a helper is called with its preconditions broken', function (): void {
    $report = exceptionTraceSurvey('helpers');
    $inputs = 5 + 2 * count(InvalidInputs::SAMPLES);
    $entries = $report['helpers'];

    expect($entries['public'])->not->toBeEmpty()
        ->and($entries['private'])->not->toBeEmpty()
        ->and($entries['function'])->toBe(['Stdnum\\Support\\modDecimalString' => $inputs])
        ->and(array_unique(array_merge(...array_values($entries))))->toHaveCount(1)
        ->and(array_sum(array_map('array_sum', $entries)))->toBe($report['attempts'])
        ->and($report['findings'])->toBe([])
        ->and($report['deprecations'])->toBe([])
        ->and($report['thrown'])->toHaveKeys([ErrorException::class, DivisionByZeroError::class]);
});

it('keeps the input out of every frame of the library, as each function is entered', function (): void {
    $report = exceptionTraceSurvey('entries');

    // One expectation, so a failure shows both: what carries the input, and every argument a
    // caller passed beyond the ones its function declares.
    expect(['findings' => $report['findings'], 'undeclared' => $report['undeclared']])->toBe(['findings' => [], 'undeclared' => []])
        ->and($report['probes'])->toBeGreaterThan(1_000)
        ->and($report['hits'])->toBeGreaterThan(50_000)
        ->and($report['redacted'])->toBeGreaterThan(50_000);
});

it('enters the framework adapters with every argument the frameworks pass', function (): void {
    $adapters = exceptionTraceSurvey('entries')['adapters'];
    // The CNPs the survey validates: the sample and its partners, valid, and its two twins, not.
    $valid = 1 + count(InvalidInputs::partners(Stdnum\RO\Cnp\Cnp::class));
    $invalid = count(InvalidInputs::twins(Stdnum\RO\Cnp\Cnp::class));
    $cnps = $valid + $invalid;

    // Laravel calls the string rule's closure with ($attribute, $value, $parameters,
    // $validator) for every value, under `cnp:adult` and `cnp:minor`; the replacer with
    // ($message, $attribute, $rule, $parameters, $validator) for every failure — an invalid
    // value fails both, a valid one exactly one; and a rule object's validate() with
    // ($attribute, $value, $fail). Symfony calls validate($value, $constraint).
    expect($adapters['Stdnum\\RO\\Cnp\\Laravel\\CnpServiceProvider::{closure}/4'] ?? 0)->toBe(2 * $cnps)
        ->and($adapters['Stdnum\\RO\\Cnp\\Laravel\\CnpServiceProvider::{closure}/5'] ?? 0)->toBe(2 * $invalid + $valid)
        ->and($adapters['Stdnum\\RO\\Cnp\\Laravel\\CnpRule::validate/3'] ?? 0)->toBe($cnps)
        ->and($adapters['Stdnum\\RO\\Cnp\\Symfony\\CnpConstraintValidator::validate/2'] ?? 0)->toBe($cnps)
        ->and($adapters['Stdnum\\Laravel\\Rules\\IdentifierRule::validate/3'] ?? 0)->toBe($cnps)
        ->and($adapters['Stdnum\\Symfony\\Validator\\IdentifierValidator::validate/2'] ?? 0)->toBe($cnps);
});

it('lists as not the input only arguments that are the same for every input on their code path', function (): void {
    $proofs = [];
    foreach (array_keys(exceptionTraceSurveyReports()) as $scenario) {
        foreach (exceptionTraceSurvey($scenario)['excluded'] as $key => $summary) {
            $proofs[$key]['inputs'] = ($proofs[$key]['inputs'] ?? 0) + $summary['inputs'];
            $proofs[$key]['proven'] = ($proofs[$key]['proven'] ?? 0) + $summary['proven'];
            $proofs[$key]['varying'] = [...($proofs[$key]['varying'] ?? []), ...$summary['varying']];
        }
    }

    // Every recorded argument is a listed one, and every listed one is reached; on no code
    // path does another input give it another value; and on at least one path two inputs
    // reach it, so the sameness is measured rather than assumed.
    expect(array_keys($proofs))->toEqualCanonicalizing(array_keys(TraceSurvey::NOT_THE_INPUT));
    foreach ($proofs as $key => $proof) {
        expect($proof['varying'])->toBe([], "{$key} follows the input on a code path: it is no coincidence; mark it #[\\SensitiveParameter]")
            ->and($proof['proven'])->toBeGreaterThan(0, "{$key}: no code path is reached by two inputs, so nothing proves it the same for every input");
    }
});

it('forgets the same memoised tables the suite does', function (): void {
    expect(TraceSurvey::MEMOISED)->toEqualCanonicalizing(memoisedTables());
});

it('inspects deprecations without aborting calls or disclosing messages and still throws on warnings', function (): void {
    $inspected = [];
    $deprecations = [];
    $handler = TraceSurvey::errorHandler(static function (ErrorException $error) use (&$inspected): void {
        $inspected[] = $error->getSeverity();
    }, $deprecations);
    $previous = error_reporting(E_ALL);
    try {
        expect(exceptionTraceSurveyDiagnostic(['entries' => ['deprecations' => TraceSurvey::deprecationSummary([])]]))->toBe('');
        foreach (['b', 'a', 'a'] as $directory) {
            expect($handler(E_DEPRECATED, 'private message', "/private/{$directory}/Probe.php", 17))->toBeTrue();
            expect($handler(E_USER_DEPRECATED, 'other message', '/private/Other.php', 17))->toBeTrue();
        }
        $handler(E_USER_DEPRECATED, 'private message', '/private/a/Probe.php', 17);
        $handler(E_DEPRECATED, 'private message', '/private/a/Probe.php', 18);
        expect(fn () => $handler(E_WARNING, 'warning', '/private/Probe.php', 21))->toThrow(ErrorException::class)
            ->and(fn () => $handler(E_USER_WARNING, 'warning', '/private/Probe.php', 21))->toThrow(ErrorException::class);
        error_reporting(E_ALL & ~E_DEPRECATED);
        expect($handler(E_DEPRECATED, 'excluded', '/private/a/Probe.php', 17))->toBeFalse();
    } finally {
        error_reporting($previous);
    }

    $diagnostic = exceptionTraceSurveyDiagnostic([
        'helpers' => ['deprecations' => TraceSurvey::deprecationSummary($deprecations)],
        'entries' => ['deprecations' => ['E_USER_DEPRECATED Other.php:17' => 1]],
    ]);
    expect(array_count_values($inspected))->toBe([E_DEPRECATED => 4, E_USER_DEPRECATED => 4])
        ->and($diagnostic)->toBe(implode(PHP_EOL, [
            'Trace survey (helpers) E_DEPRECATED Probe.php:17 [1] × 2',
            'Trace survey (helpers) E_DEPRECATED Probe.php:17 [2] × 1',
            'Trace survey (helpers) E_DEPRECATED Probe.php:18 [1] × 1',
            'Trace survey (helpers) E_USER_DEPRECATED Other.php:17 × 3',
            'Trace survey (helpers) E_USER_DEPRECATED Probe.php:17 [1] × 1',
            'Trace survey (entries) E_USER_DEPRECATED Other.php:17 × 1',
        ]));
});
