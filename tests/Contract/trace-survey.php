<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

/*
 * Run by ExceptionTraceSurveyTest in a fresh process, with zend.exception_ignore_args=0 and
 * string arguments recorded whole: one scenario of the trace survey, against the library
 * under <library> — the repository itself, or a temporary copy whose data files the
 * scenario damages, or one whose every function reports the frame it was entered with.
 * Every exception that reaches this script, and in the entries scenario every frame
 * entered, is read argument by argument — the arguments the function declares and the
 * ones its caller passes beyond them: an argument of a frame of the library that carries
 * a part of the caller's input and is not a SensitiveParameterValue is a finding. In that
 * scenario an argument the caller passes beyond the declared ones is a finding
 * whatever it holds: only a declared parameter can be marked. Every argument listed in
 * TraceSurvey::NOT_THE_INPUT is recorded with its code path, so the test can prove it the
 * same for every input on that path. Prints one JSON report; a finding names the frame and
 * the position of the part, never the input.
 *
 * Example from the repository root (see docs/development/testing.md for helpers):
 *   php -d error_reporting=-1 -d zend.exception_ignore_args=0 \
 *       -d zend.exception_string_param_max_len=1000000 -d memory_limit=1G \
 *       tests/Contract/trace-survey.php . . validation
 *
 * scenarios: validation  every throwing entry point of every registered type, every
 *                        representative invalid input
 *            faults      every entry point and detect(), the CNP functions, with each data
 *                        file of the copy missing, unreadable, not a table, unparsable, or a
 *                        table of the wrong shape
 *            vies        Vies::verify() with an injected client, factory, stream or cache
 *                        that fails
 *            boundary    every entry point given a value of the wrong type
 *            helpers     the instrumented copy: eligible public and non-public static
 *                        helpers called directly, including with broken preconditions
 *            entries     the instrumented copy: every frame entered on the way through
 *                        every entry point, detect(), the CNP functions, VIES and the adapters
 * The handler only processes levels enabled by error_reporting(). It inspects
 * deprecation frames and reports counts without interrupting the call. Other
 * reported errors throw ErrorException. The JSON includes a private source path
 * to verify class loading. Only the deprecation summary goes to PHPUnit.
 */

use Stdnum\Contract\NationalVatNumber;
use Stdnum\Detection\Scope;
use Stdnum\Iso;
use Stdnum\Registry\Registry;
use Stdnum\Stdnum as Facade;
use Stdnum\Tests\Contract\InvalidInputs;
use Stdnum\Tests\Contract\TraceSurvey;

/** The instrumented copy calls this first in every function: it reads the frame just entered. */
final class StdnumTraceSurveyProbe
{
    public static bool $on = false;

    /** @var array<string, string> */
    public static array $forms = [];

    /** The compact form of the current input, hashed: two spellings of one value are one input. */
    public static string $input = '';

    public static ?DateTimeImmutable $reference = null;

    public static int $hits = 0;

    /** In helpers, record the first body entered. An empty string means none so far. */
    public static ?string $helper = null;

    /** What the VIES observer received: kept here, not in a variable the observer captures. */
    public static array $observed = [];

    /**
     * @param int $declared how many parameters the entered function declares
     * @param bool $variadic whether its last one collects the rest
     */
    public static function hit(int $declared = -1, bool $variadic = false): null
    {
        if (self::$on) {
            self::$on = false;
            if (self::$helper !== null) {
                $frame = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1];
                self::$helper = (isset($frame['class']) ? $frame['class'].'::' : '').$frame['function'];

                return null;
            }
            self::$hits++;
            $trace = (new Exception())->getTrace();
            $frame = $trace[1] ?? null;
            if ($frame !== null) {
                stdnumTraceSurveyRead($frame, 'entered', array_slice($trace, 1));
                stdnumTraceSurveyCount($frame, $declared, $variadic);
            }
            self::$on = true;
        }

        return null;
    }
}

[, $repo, $library, $scenario] = $argv;
$repo = (string) realpath($repo);
$library = (string) realpath($library);
if ($library !== $repo) {
    // The copy's function files first: Composer's own include of the repository's is then
    // a no-op (both are guarded by function_exists), and every class comes from the copy.
    require $library.'/src/Support/functions.php';
    require $library.'/src/RO/Cnp/Functions.php';
}
require $repo.'/vendor/autoload.php';
if ($library !== $repo) {
    spl_autoload_register(static function (string $class) use ($library): void {
        if (str_starts_with($class, 'Stdnum\\') && ! str_starts_with($class, 'Stdnum\\Tests\\')) {
            $file = $library.'/src/'.str_replace('\\', '/', substr($class, 7)).'.php';
            if (is_file($file)) {
                require $file;
            }
        }
    }, true, true);
}

$reference = new DateTimeImmutable(InvalidInputs::NOW, new DateTimeZone('UTC'));
StdnumTraceSurveyProbe::$reference = $reference;
$report = [
    'scenario' => $scenario,
    'exception_ignore_args' => ini_get('zend.exception_ignore_args'),
    'executes' => (string) (new ReflectionClass(Facade::class))->getFileName(),
    'attempts' => 0,
    'thrown' => [],
    'frames' => 0,
    'redacted' => 0,
    'faults' => [],
    'findings' => [],
    'undeclared' => [],
    'adapters' => [],
    'excluded' => [],
    'controls' => [],
];

/**
 * Read one frame: every argument of a library frame that carries a part of the input is a
 * finding. An argument listed in TraceSurvey::NOT_THE_INPUT is recorded instead, with its
 * code path, its frame's other arguments and the input, for the variation proof.
 *
 * @param list<array<string, mixed>> $stack the frame and the frames above it
 */
function stdnumTraceSurveyRead(array $frame, string $how, array $stack = []): void
{
    global $report, $library;
    if (! TraceSurvey::isLibraryFrame($frame)) {
        return;
    }
    $report['frames']++;
    foreach ($frame['args'] ?? [] as $position => $arg) {
        if ($arg instanceof SensitiveParameterValue) {
            $report['redacted']++;

            continue;
        }
        $key = TraceSurvey::key($frame, (int) $position);
        if (isset(TraceSurvey::NOT_THE_INPUT[$key])) {
            $others = [];
            foreach ($frame['args'] as $p => $other) {
                $others[$p] = $p === $position ? null : TraceSurvey::fingerprint($other);
            }
            $path = TraceSurvey::path($stack === [] ? [$frame] : $stack, $library);
            $group = md5($path.'|'.json_encode($others));
            $report['excluded'][$key][$group]['path'] ??= $path;
            $report['excluded'][$key][$group]['inputs'][StdnumTraceSurveyProbe::$input][TraceSurvey::fingerprint($arg)] = true;

            continue;
        }
        $part = TraceSurvey::carried($arg, StdnumTraceSurveyProbe::$forms, StdnumTraceSurveyProbe::$reference);
        if ($part !== null) {
            $report['findings'][$key.' ('.$how.')'] = $part;
        }
    }
}

/**
 * In the instrumented copy: an argument a caller passes beyond the parameters a library
 * function declares cannot be marked, so it is a finding whatever it holds; and each frame
 * of the framework adapters is counted by the number of arguments its caller passed.
 */
function stdnumTraceSurveyCount(array $frame, int $declared, bool $variadic): void
{
    global $report;
    if (! TraceSurvey::isLibraryFrame($frame)) {
        return;
    }
    $passed = count($frame['args'] ?? []);
    if ($declared >= 0 && ! $variadic) {
        for ($p = $declared; $p < $passed; $p++) {
            $key = TraceSurvey::key($frame, $p);
            $report['undeclared'][$key] = ($report['undeclared'][$key] ?? 0) + 1;
        }
    }
    if (preg_match('/^Stdnum\\\\(?:RO\\\\Cnp\\\\)?(?:Laravel|Symfony)\\\\/', (string) ($frame['class'] ?? '')) === 1) {
        $name = substr(TraceSurvey::key($frame, 0), 0, -2).'/'.$passed;
        $report['adapters'][$name] = ($report['adapters'][$name] ?? 0) + 1;
    }
}

function stdnumTraceSurveyInspect(Throwable $error): void
{
    $wasOn = StdnumTraceSurveyProbe::$on;
    StdnumTraceSurveyProbe::$on = false;
    try {
        $trace = $error->getTrace();
        foreach ($trace as $i => $frame) {
            stdnumTraceSurveyRead($frame, 'in a '.$error::class, array_slice($trace, $i));
        }
    } finally {
        StdnumTraceSurveyProbe::$on = $wasOn;
    }
}

/** Count attempts, including boundary calls rejected before entry. Inspect whatever they throw. */
$call = static function (string $input, callable $fn) use (&$report): mixed {
    StdnumTraceSurveyProbe::$forms = TraceSurvey::forms($input);
    StdnumTraceSurveyProbe::$input = md5(StdnumTraceSurveyProbe::$forms['compact'] ?? $input);
    $report['attempts']++;
    StdnumTraceSurveyProbe::$on = true;
    try {
        return $fn();
    } catch (Throwable $e) {
        StdnumTraceSurveyProbe::$on = false;
        for ($t = $e; $t !== null; $t = $t->getPrevious()) {
            $report['thrown'][$t::class] = ($report['thrown'][$t::class] ?? 0) + 1;
            stdnumTraceSurveyInspect($t);
        }

        return null;
    } finally {
        StdnumTraceSurveyProbe::$on = false;
    }
};

$deprecations = [];
set_error_handler(TraceSurvey::errorHandler(stdnumTraceSurveyInspect(...), $deprecations));

/** @return list<string> the entry methods of a registered type */
$entryMethods = static function (string $class): array {
    $methods = ['__construct', 'parse', 'tryParse', 'isValid', 'check'];
    foreach (['fromNationalNumber', 'countryFor', 'isValidFormat', 'isValidChecksum', 'isValidCounty', 'isValidDate'] as $method) {
        if (method_exists($class, $method)) {
            $methods[] = $method;
        }
    }

    return $methods;
};
$wantsNow = static fn (string $class, string $method): bool => in_array('now', array_map(
    static fn (ReflectionParameter $p): string => $p->getName(),
    (new ReflectionMethod($class, $method))->getParameters(),
), true);
$enter = static function (string $class, string $method, mixed $input) use ($wantsNow, $reference): mixed {
    $now = $wantsNow($class, $method) ? ['now' => $reference] : [];

    return $method === '__construct' ? new $class($input, ...$now) : $class::$method($input, ...$now);
};
$classes = array_keys(InvalidInputs::SAMPLES);
/** @return list<string> the sample of a type and its two twins (the last character moved on) */
$valid = static fn (string $class): array => [InvalidInputs::SAMPLES[$class], ...InvalidInputs::twins($class)];

$psr17 = new Nyholm\Psr7\Factory\Psr17Factory();
$cache = static fn (?Closure $failure = null): Psr\SimpleCache\CacheInterface => new class ($failure) implements Psr\SimpleCache\CacheInterface {
    /** @var array<string, mixed> */
    private array $data = [];

    public function __construct(private ?Closure $failure)
    {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->failure !== null ? throw ($this->failure)() : ($this->data[$key] ?? $default);
    }

    public function set(string $key, mixed $value, null|int|DateInterval $ttl = null): bool
    {
        if ($this->failure !== null) {
            throw ($this->failure)();
        }
        $this->data[$key] = $value;

        return true;
    }

    public function delete(string $key): bool
    {
        return true;
    }

    public function clear(): bool
    {
        return true;
    }

    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        return [];
    }

    public function setMultiple(iterable $values, null|int|DateInterval $ttl = null): bool
    {
        return true;
    }

    public function deleteMultiple(iterable $keys): bool
    {
        return true;
    }

    public function has(string $key): bool
    {
        return false;
    }
};
$client = static fn (Closure $respond): Psr\Http\Client\ClientInterface => new class ($respond) implements Psr\Http\Client\ClientInterface {
    public function __construct(private Closure $respond)
    {
    }

    public function sendRequest(Psr\Http\Message\RequestInterface $request): Psr\Http\Message\ResponseInterface
    {
        return ($this->respond)($request);
    }
};
$valid200 = static fn (): Psr\Http\Message\ResponseInterface => $psr17->createResponse(200)
    ->withBody($psr17->createStream('{"isValid":true,"userError":"VALID","name":"SURVEY TRADER","address":"SURVEY STREET"}'));
$verify = static function (Psr\Http\Client\ClientInterface $http, Psr\Http\Message\RequestFactoryInterface $factory, Psr\SimpleCache\CacheInterface $store, ?Closure $observer = null) use ($call, $enter, $classes): void {
    $vies = new Stdnum\Vies\Vies($http, $factory, $store, 'survey-secret', cacheTraderInfo: true, negativeTtl: 60, onCacheFailure: $observer);
    foreach ($classes as $class) {
        if (is_a($class, Stdnum\Verification\ExistenceVerifiable::class, true)) {
            $input = InvalidInputs::SAMPLES[$class];
            $subject = $enter($class, 'parse', $input);
            $call($input, static fn () => $vies->verify($subject));
        }
    }
};

switch ($scenario) {
    case 'validation':
        foreach (InvalidInputs::throwingEntryPoints() as [$class, $method]) {
            foreach (InvalidInputs::for($class) as $input) {
                $call($input, static fn () => $enter($class, $method, $input));
            }
        }
        break;

    case 'faults':
        // One process for every fault: each table is dropped from memory before the next.
        $forget = static function (): void {
            foreach ([[Registry::class, 'entries'], [Stdnum\IT\CodiceFiscale\Internal\Belfiore::class, 'map']] as [$class, $property]) {
                (new ReflectionProperty($class, $property))->setValue(null, null);
            }
        };
        foreach (array_keys(TraceSurvey::FAULTS) as $target) {
            foreach (TraceSurvey::FAULT_MODES as $mode) {
                $forget();
                $damage = TraceSurvey::damage($library, $target, $mode);
                $before = array_sum($report['thrown']);
                try {
                    foreach ($classes as $class) {
                        foreach ($entryMethods($class) as $method) {
                            foreach ($valid($class) as $input) {
                                $call($input, static fn () => $enter($class, $method, $input));
                            }
                        }
                        foreach ($valid($class) as $input) {
                            $call($input, static fn () => Facade::detect($input, Scope::everything(), $reference));
                            $call($input, static fn () => Facade::detect($input, Scope::country(Iso::from(substr($class, 7, 2))), $reference));
                        }
                    }
                    foreach ($valid(Stdnum\RO\Cnp\Cnp::class) as $input) {
                        foreach (['isValidCnp', 'extractBirthDate', 'extractGender'] as $function) {
                            $call($input, static fn () => ('Stdnum\\RO\\Cnp\\Functions\\'.$function)($input, $reference));
                        }
                    }
                } finally {
                    TraceSurvey::repair($library, $target);
                }
                $report['faults']["{$target}:{$mode}"] = ['effective' => $damage['effective'], 'thrown' => array_sum($report['thrown']) - $before];
            }
        }
        $forget();
        break;

    case 'vies':
        $verify($client(static fn () => throw new RuntimeException('the client failed')), $psr17, $cache());
        $verify($client(static fn () => throw new TypeError('the client has a bug')), $psr17, $cache());
        $verify($client(static fn () => throw new class ('network down') extends RuntimeException implements Psr\Http\Client\NetworkExceptionInterface {
            public function getRequest(): Psr\Http\Message\RequestInterface
            {
                return (new Nyholm\Psr7\Factory\Psr17Factory())->createRequest('GET', 'https://vies.invalid/');
            }
        }), $psr17, $cache());
        $verify($client($valid200), new class () implements Psr\Http\Message\RequestFactoryInterface {
            public function createRequest(string $method, $uri): Psr\Http\Message\RequestInterface
            {
                throw new InvalidArgumentException('the factory failed');
            }
        }, $cache());
        $verify($client(static fn () => $psr17->createResponse(200)->withBody(new class () implements Psr\Http\Message\StreamInterface {
            public function __toString(): string
            {
                return '';
            }

            public function close(): void
            {
            }

            public function detach()
            {
                return null;
            }

            public function getSize(): ?int
            {
                return null;
            }

            public function tell(): int
            {
                return 0;
            }

            public function eof(): bool
            {
                return false;
            }

            public function isSeekable(): bool
            {
                return false;
            }

            public function seek(int $offset, int $whence = SEEK_SET): void
            {
            }

            public function rewind(): void
            {
            }

            public function isWritable(): bool
            {
                return false;
            }

            public function write(string $string): int
            {
                return 0;
            }

            public function isReadable(): bool
            {
                return true;
            }

            public function read(int $length): string
            {
                throw new RuntimeException('the stream failed');
            }

            public function getContents(): string
            {
                return '';
            }

            public function getMetadata(?string $key = null)
            {
                return null;
            }
        })), $psr17, $cache());
        // A failing store: its exception reaches the application through the observer.
        // It keeps what it receives in StdnumTraceSurveyProbe, not in a variable it captures:
        // the observer is an argument of Vies' constructor, whose frame the survey reads.
        $observer = static function (Stdnum\Vies\ViesCacheOperation $operation, Throwable $cause): void {
            StdnumTraceSurveyProbe::$observed[] = $cause;
        };
        $verify($client($valid200), $psr17, $cache(static fn () => new RuntimeException('the store failed')), $observer);
        foreach (StdnumTraceSurveyProbe::$observed as $cause) {
            $report['thrown']['observed '.$cause::class] = ($report['thrown']['observed '.$cause::class] ?? 0) + 1;
            foreach ($cause->getTrace() as $i => $frame) {
                stdnumTraceSurveyRead($frame, 'in the store\'s exception', array_slice($cause->getTrace(), $i));
            }
        }
        break;

    case 'boundary':
        foreach ($classes as $class) {
            foreach ($entryMethods($class) as $method) {
                foreach ([1850327414665, 7319482650137, 1.5, ['x'], null, new stdClass()] as $value) {
                    $call(is_int($value) ? (string) $value : get_debug_type($value), static fn () => $enter($class, $method, $value));
                }
            }
        }
        foreach ([1850327414665, ['x'], null] as $value) {
            $call(is_int($value) ? (string) $value : get_debug_type($value), static fn () => Facade::detect($value, Scope::everything()));
            foreach (['isValidCnp', 'extractBirthDate', 'extractGender', 'calculateAge'] as $function) {
                $call(is_int($value) ? (string) $value : get_debug_type($value), static fn () => ('Stdnum\\RO\\Cnp\\Functions\\'.$function)($value));
            }
        }
        $validator = Symfony\Component\Validator\Validation::createValidator();
        foreach ([1850327414665, 7319482650137] as $value) {
            $call((string) $value, static fn () => $validator->validate($value, new Stdnum\RO\Cnp\Symfony\CnpConstraint()));
        }
        break;

    case 'helpers':
        // The same exception class can signal a failed invocation or a helper's
        // own rejection. Check the first statement independently, even on a throw.
        $probe = static function (string $group, string $symbol, string $input, Closure $invoke) use ($call, &$report): void {
            StdnumTraceSurveyProbe::$helper = '';
            $call($input, $invoke);
            if (StdnumTraceSurveyProbe::$helper !== $symbol) {
                fwrite(STDERR, "Trace survey did not enter {$symbol}\n");
                exit(1);
            }
            $report['helpers'][$group][$symbol] = ($report['helpers'][$group][$symbol] ?? 0) + 1;
        };
        $strings = ['', '0', '12', 'ABC', str_repeat('7', 40)];
        foreach ($classes as $class) {
            $strings[] = InvalidInputs::SAMPLES[$class];
            $strings[] = (string) preg_replace('/[^A-Za-z0-9]/', '', InvalidInputs::SAMPLES[$class]);
        }
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($library.'/src', FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $path = substr($file->getPathname(), strlen($library.'/src/'), -4);
            // BundledData::table() takes the path of a data file, never an identifier: every
            // library call passes a resource path (its argument is in NOT_THE_INPUT, proven
            // the same for every input), so a call with an identifier for a path is no route.
            if (! preg_match('#^(Algorithm|Support)/|/Internal/#', $path) || $path === 'Support/BundledData') {
                continue;
            }
            $class = 'Stdnum\\'.str_replace('/', '\\', $path);
            if (! class_exists($class)) {
                continue;
            }
            foreach (TraceSurvey::helperMethods($class) as $method) {
                $parameters = $method->getParameters();
                $first = $parameters[0] ?? null;
                if (! $first?->getType() instanceof ReflectionNamedType || $first->getType()->getName() !== 'string') {
                    continue;
                }
                // The other required parameters: small values, so no integer of two digits can
                // match a part of the input by coincidence.
                $rest = [];
                foreach (array_slice($parameters, 1) as $parameter) {
                    if ($parameter->isOptional()) {
                        break;
                    }
                    $type = $parameter->getType() instanceof ReflectionNamedType ? $parameter->getType()->getName() : 'mixed';
                    $rest[] = match ($type) {
                        'int' => 0,
                        'string' => 'A',
                        'bool' => true,
                        'array' => [1, 2, 3],
                        DateTimeImmutable::class => $reference,
                        'callable', Closure::class => static fn (): bool => true,
                        default => null,
                    };
                }
                if (in_array(null, $rest, true)) {
                    continue;
                }
                $visibility = $method->isPublic() ? 'public' : ($method->isPrivate() ? 'private' : 'protected');
                $symbol = $class.'::'.$method->getName();
                foreach ($strings as $input) {
                    $probe($visibility, $symbol, $input, static fn () => $method->invoke(null, $input, ...$rest));
                }
            }
        }
        foreach ($strings as $input) {
            $probe('function', 'Stdnum\\Support\\modDecimalString', $input, static fn () => Stdnum\Support\modDecimalString($input, 0));
        }
        break;

    case 'entries':
        if (! str_contains((string) file_get_contents($library.'/src/Stdnum.php'), 'StdnumTraceSurveyProbe::hit(')) {
            fwrite(STDERR, "the library at {$library} is not instrumented\n");
            exit(2);
        }
        // Every memoised table is forgotten before the first two values of each type, so the
        // frames that build one are entered by two inputs, not only by the first a process
        // happens to read: the variation proof needs two.
        $forget = static function (): void {
            foreach (TraceSurvey::MEMOISED as [$class, $property]) {
                (new ReflectionProperty($class, $property))->setValue(null, null);
            }
        };
        foreach ($classes as $class) {
            // The sample, its twins, another valid value of the same shape (so the frames a
            // valid value reaches are reached by two inputs), and representative invalid ones.
            $inputs = [...$valid($class), ...InvalidInputs::partners($class), ...array_slice(InvalidInputs::for($class), 0, 12)];
            foreach ($inputs as $i => $input) {
                if ($i < 2) {
                    $forget();
                }
                $value = $call($input, static fn () => $enter($class, 'parse', $input));
                if (is_a($class, NationalVatNumber::class, true)) {
                    $call($input, static fn () => $enter($class, 'fromNationalNumber', $input));
                }
                if (is_object($value)) {
                    // The value's own methods: with no argument, every case of an enum it takes
                    // (a format), or the reference instant.
                    foreach ((new ReflectionObject($value))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                        if ($method->isStatic() || $method->isConstructor() || $method->getNumberOfRequiredParameters() > 1) {
                            continue;
                        }
                        $first = $method->getParameters()[0] ?? null;
                        $type = $first?->getType() instanceof ReflectionNamedType ? $first->getType()->getName() : null;
                        if ($first === null) {
                            $call($input, static fn () => $method->invoke($value));
                        } elseif ($type !== null && enum_exists($type)) {
                            foreach ($type::cases() as $case) {
                                $call($input, static fn () => $method->invoke($value, $case));
                            }
                        } elseif ($type === DateTimeImmutable::class) {
                            $call($input, static fn () => $method->invoke($value, $reference));
                        } elseif ($first->isOptional()) {
                            $call($input, static fn () => $method->invoke($value));
                        }
                    }
                }
            }
            foreach ([...$valid($class), ...InvalidInputs::partners($class)] as $input) {
                $call($input, static fn () => Facade::detect($input, Scope::everything(), $reference));
            }
        }
        foreach ([InvalidInputs::SAMPLES['Stdnum\\EU\\Vat']] as $input) {
            $call($input, static fn () => Stdnum\EU\Vat::countryFor($input));
        }
        foreach ([...$valid(Stdnum\RO\Cnp\Cnp::class), ...InvalidInputs::partners(Stdnum\RO\Cnp\Cnp::class)] as $input) {
            foreach (['isValidFormat', 'isValidChecksum', 'isValidCounty'] as $method) {
                $call($input, static fn () => Stdnum\RO\Cnp\Cnp::$method($input));
            }
            $call($input, static fn () => Stdnum\RO\Cnp\Cnp::isValidDate($input, $reference));
            foreach (['isValidCnp', 'extractBirthDate', 'extractGender'] as $function) {
                $call($input, static fn () => ('Stdnum\\RO\\Cnp\\Functions\\'.$function)($input, $reference));
            }
            $call($input, static fn () => Stdnum\RO\Cnp\Functions\calculateAgeAt($input, $reference));
            $validator = Symfony\Component\Validator\Validation::createValidator();
            $call($input, static fn () => $validator->validate($input, new Stdnum\RO\Cnp\Symfony\CnpConstraint(minAge: 18, now: $reference)));
            $factory = new Illuminate\Validation\Factory(new Illuminate\Translation\Translator(new Illuminate\Translation\ArrayLoader(), 'en'));
            $container = new Illuminate\Container\Container();
            $container->instance('validator', $factory);
            // The facade keeps the factory it resolved first: forget it, or the provider
            // registers its rule on the first input's factory and every later one lacks it.
            Illuminate\Support\Facades\Facade::clearResolvedInstances();
            Illuminate\Support\Facades\Facade::setFacadeApplication($container);
            (new Stdnum\RO\Cnp\Laravel\CnpServiceProvider($container))->boot();
            $call($input, static fn () => $factory->make(['cnp' => $input], ['cnp' => [new Stdnum\RO\Cnp\Laravel\CnpRule(minAge: 18, now: $reference)]])->passes());
            $call($input, static fn () => $factory->make(['cnp' => $input], ['cnp' => 'cnp:adult'])->passes());
            $call($input, static fn () => $factory->make(['id' => $input], ['id' => [Stdnum\Laravel\Rules\IdentifierRule::for('ro.cnp', now: $reference)]])->passes());
            $call($input, static fn () => $validator->validate($input, new Stdnum\Symfony\Validator\Identifier('ro.cnp', now: $reference)));
            // A failing value reaches the replacer; an application message may name the value
            // with :input, which Laravel fills in before it calls the replacer.
            $call($input, static fn () => $factory->make(['cnp' => $input], ['cnp' => 'cnp:minor'], ['cnp.cnp' => 'The value :input is not :requirement.'])->messages()->all());
        }
        $verify($client($valid200), $psr17, $cache());
        $report['hits'] = StdnumTraceSurveyProbe::$hits;
        break;

    default:
        fwrite(STDERR, "unknown scenario {$scenario}\n");
        exit(2);
}

restore_error_handler();
$report['deprecations'] = TraceSurvey::deprecationSummary($deprecations);

// The controls: each is an unmarked argument holding a part of the input, recorded by PHP
// in a real trace and read as a frame of the library would be, and each must be found — so
// an empty list of findings above is a measurement, not a blind spot. One for every way a
// part of the input can sit in an argument: as the argument, as an argument the function
// does not declare, inside a closure (the object it is bound to, a variable it uses), deep
// inside arrays and objects, and far into a long array.
function stdnum_trace_survey_control(string $value): never
{
    throw new RuntimeException('control');
}
function stdnum_trace_survey_control_undeclared(): never
{
    throw new RuntimeException('control');
}
final class StdnumTraceSurveyHolder
{
    public function __construct(public mixed $held)
    {
    }

    public function closure(): Closure
    {
        return fn (): mixed => $this->held;
    }
}
$controlInput = '7319482650137';
$part = substr($controlInput, 4, 4);
$deep = $part;
for ($i = 0; $i < 12; $i++) {
    $deep = $i % 2 === 0 ? [$deep] : new StdnumTraceSurveyHolder($deep);
}
$controls = [
    'argument' => static fn () => stdnum_trace_survey_control($part),
    'undeclared' => static fn () => stdnum_trace_survey_control_undeclared($part),
    'bound closure' => static fn () => stdnum_trace_survey_control_undeclared((new StdnumTraceSurveyHolder($part))->closure()),
    'used variable' => static fn () => stdnum_trace_survey_control_undeclared(static fn (): string => $part),
    'deep' => static fn () => stdnum_trace_survey_control_undeclared($deep),
    'far' => static fn () => stdnum_trace_survey_control_undeclared([...array_fill(0, 500, 'x'), $part]),
];
StdnumTraceSurveyProbe::$forms = TraceSurvey::forms($controlInput);
foreach ($controls as $name => $control) {
    try {
        $control();
    } catch (RuntimeException $e) {
        $findings = $report['findings'];
        $report['findings'] = [];
        stdnumTraceSurveyRead(['class' => 'Stdnum\\Control', 'function' => 'control', 'args' => $e->getTrace()[0]['args'] ?? []], 'control');
        $report['controls'][$name] = $report['findings'] === [] ? null : array_values($report['findings'])[0];
        $report['findings'] = $findings;
    }
}

// The variation record, summarised: for every listed argument and every group (one code
// path, the frame's other arguments the same), whether two inputs reached it and whether
// they gave it the same value. A group of one input proves nothing either way.
$summary = [];
foreach ($report['excluded'] as $key => $groups) {
    $summary[$key] = ['inputs' => 0, 'groups' => count($groups), 'proven' => 0, 'varying' => []];
    foreach ($groups as $group) {
        $values = array_map(static function (array $fingerprints): string {
            ksort($fingerprints);

            return implode(',', array_keys($fingerprints));
        }, $group['inputs']);
        $summary[$key]['inputs'] += count($values);
        if (count($values) >= 2) {
            if (count(array_unique($values)) === 1) {
                $summary[$key]['proven']++;
            } else {
                $summary[$key]['varying'][] = $group['path'];
            }
        }
    }
}
$report['excluded'] = $summary;

// The control of the probe's count: a function of the library entered with an argument it
// does not declare is a finding of its own, whatever the argument holds.
if ($scenario === 'entries') {
    eval('namespace Stdnum\\TraceSurveyControl; function entered(): void { \\StdnumTraceSurveyProbe::hit(0, false); }');
    $undeclared = $report['undeclared'];
    $report['undeclared'] = [];
    StdnumTraceSurveyProbe::$on = true;
    Stdnum\TraceSurveyControl\entered('an undeclared argument');
    StdnumTraceSurveyProbe::$on = false;
    $report['controls']['undeclared, counted'] = array_keys($report['undeclared']);
    $report['undeclared'] = $undeclared;
}

echo json_encode($report, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
