<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Contract;

use BackedEnum;
use Closure;
use DateTimeInterface;
use ErrorException;
use FilesystemIterator;
use PhpParser\Node;
use PhpParser\NodeFinder;
use PhpParser\ParserFactory;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionFunction;
use ReflectionMethod;
use RuntimeException;
use SensitiveParameterValue;
use UnitEnum;

/**
 * The trace survey of `ExceptionTraceSurveyTest`: which frame arguments carry a part of
 * the caller's input, the damaged data files a survey copy of the library is given, and
 * the instrumented copy whose every function reports the frame it was entered with.
 *
 * A frame of the library is one whose class is under `Stdnum\` (closures included) or
 * a function declared under `Stdnum\` — not a test's, not the application's, not a
 * framework's, not PHP's own (`array_map`, `usort`…), which no attribute can mark. Every
 * argument such a frame records is read: the ones its function declares and the ones a
 * caller passes beyond them (Laravel calls a closure with more arguments than it may
 * declare; PHP records them all).
 */
final class TraceSurvey
{
    /**
     * Public and non-public static methods with their own body. The caller
     * checks whether it can supply the arguments for a direct string probe.
     *
     * @param  class-string  $class
     * @return iterable<ReflectionMethod>
     */
    public static function helperMethods(string $class): iterable
    {
        foreach ((new ReflectionClass($class))->getMethods(ReflectionMethod::IS_STATIC) as $method) {
            if (! $method->isAbstract() && $method->getDeclaringClass()->getName() === $class) {
                yield $method;
            }
        }
    }

    /**
     * Inspect deprecation frames without interrupting the framework call under test.
     * Only levels enabled by error_reporting() reach the inspection or throw.
     * Keep each source path local to this scenario until deprecationSummary().
     *
     * @param  Closure(ErrorException): void  $inspect
     * @param  array<string, array<string, int>>  $deprecations
     * @return Closure(int, string, string, int): bool
     */
    public static function errorHandler(Closure $inspect, array &$deprecations): Closure
    {
        return static function (int $level, string $message, string $file, int $line) use ($inspect, &$deprecations): bool {
            if ((error_reporting() & $level) === 0) {
                return false;
            }
            $error = new ErrorException($message, 0, $level, $file, $line);
            if ($level !== E_DEPRECATED && $level !== E_USER_DEPRECATED) {
                throw $error;
            }
            $inspect($error);
            $severity = $level === E_DEPRECATED ? 'E_DEPRECATED' : 'E_USER_DEPRECATED';
            $location = $severity.' '.basename($file).':'.$line;
            $deprecations[$file][$location] = ($deprecations[$file][$location] ?? 0) + 1;

            return true;
        };
    }

    /**
     * Give files with the same basename a stable ordinal within this scenario.
     * Neither paths nor messages belong in the diagnostics sent to PHPUnit.
     *
     * @param  array<string, array<string, int>>  $deprecations
     * @return array<string, int>
     */
    public static function deprecationSummary(array $deprecations): array
    {
        $sources = [];
        foreach ($deprecations as $file => $locations) {
            $sources[basename($file)][$file] = $locations;
        }
        $summary = [];
        foreach ($sources as $files) {
            ksort($files, SORT_STRING);
            foreach (array_values($files) as $index => $locations) {
                $ordinal = count($files) > 1 ? ' ['.($index + 1).']' : '';
                foreach ($locations as $location => $count) {
                    $summary[$location.$ordinal] = $count;
                }
            }
        }
        ksort($summary, SORT_STRING);

        return $summary;
    }

    /** The data files a survey copy can be given, and how each can be damaged (Portability and shared primitives). */
    public const FAULTS = [
        'belfiore' => 'resources/it/belfiore.php',
        'manifest' => 'resources/registry/manifest.generated.php',
    ];

    public const FAULT_MODES = ['missing', 'unreadable', 'notarray', 'unparsable', 'wrongshape'];

    /**
     * The memoised tables of the library (`memoisedTables()` in tests/Pest.php, which the
     * test checks this against): a survey forgets them before a call when it needs the
     * frames that build them entered again.
     *
     * @var list<array{0: class-string, 1: string}>
     */
    public const MEMOISED = [
        ['Stdnum\\Doctrine\\IdentifierTypeRegistry', 'validatedMap'],
        ['Stdnum\\Global\\Internal\\IbanProfiles', 'profiles'],
        ['Stdnum\\Gs1\\Internal\\Fields', 'dictionary'],
        ['Stdnum\\EU\\Internal\\NaceCatalog', 'tables'],
        ['Stdnum\\RO\\Internal\\CaenCatalog', 'tables'],
        ['Stdnum\\US\\Internal\\Naics2022Catalog', 'members'],
        ['Stdnum\\US\\Internal\\Naics2022Catalog', 'labels'],
        ['Stdnum\\Registry\\UnsupportedIdentifiers', 'entries'],
        ['Stdnum\\Registry\\Registry', 'entries'],
        ['Stdnum\\RO\\Cnp\\Internal\\Counties', 'map'],
        ['Stdnum\\IT\\CodiceFiscale\\Internal\\Belfiore', 'map'],
    ];

    /**
     * Frame arguments of the library that hold no part of the input, though the part
     * search below can match them by coincidence: each is listed with what it holds.
     * A parameter that does carry the input must be #[\SensitiveParameter] instead.
     *
     * Each entry is proven by variation, not by its description: on every code path the
     * survey reaches it by (the same frames from the same lines) with the same other
     * arguments, every input gives it the same value, and at least one such path is
     * reached by two different inputs (`ExceptionTraceSurveyTest`, "lists as not the input
     * only…"). An argument that follows the input on one path — a weight vector chosen by
     * the input's length, the registry entry of the type that matched — is no coincidence
     * and is marked instead. An entry no scenario reaches is not listed.
     *
     * @var array<string, string> "Class::method@position" => what the argument is
     */
    public const NOT_THE_INPUT = [
        'Stdnum\\Detection\\Candidate::__construct@2' => 'the country of the matched type, from the registry: the same for every input that matched the same type (argument 0)',
        'Stdnum\\RO\\Cnp\\ValueObject\\County::__construct@0' => 'a row of the county table, built from constants',
        'Stdnum\\RO\\Cnp\\ValueObject\\County::__construct@3' => 'a row of the county table, built from constants',
        'Stdnum\\Support\\DecimalString::mod@1' => 'the modulus',
        'Stdnum\\Support\\modDecimalString@1' => 'the modulus',
        'Stdnum\\Support\\Mask::window@1' => 'the offset the mask reveals from',
        'Stdnum\\Support\\Mask::window@2' => 'the number of characters the mask reveals',
        'Stdnum\\Support\\Mask::revealTrailing@1' => 'the number of characters the mask reveals',
        'Stdnum\\Support\\BundledData::table@0' => 'the path of the data file',
        'Stdnum\\RO\\Cnp\\Laravel\\CnpRule::__construct@0' => 'the rule\'s configured minimum age',
        'Stdnum\\RO\\Cnp\\Laravel\\CnpRule::__construct@1' => 'the rule\'s configured maximum age',
        'Stdnum\\RO\\Cnp\\Symfony\\CnpConstraint::__construct@0' => 'the constraint\'s configured minimum age',
        'Stdnum\\RO\\Cnp\\Symfony\\CnpConstraint::__construct@1' => 'the constraint\'s configured maximum age',
        'Stdnum\\RO\\Cnp\\Symfony\\CnpConstraintValidator::validate@1' => 'the constraint, with its configured ages',
        'Stdnum\\RO\\Cnp\\Cnp::isAdult@0' => 'the age the caller asks about',
        // A closure's key names its class only, so this one is shared with the 21 match
        // predicates of the same table, whose argument 0 is the value and is marked: were one
        // unmarked, its value would follow the input on its path and fail the proof.
        'Stdnum\\Registry\\UnsupportedIdentifiers::{closure}@0' => 'a row of the declared-but-unsupported table, which its sort compares: built from constants',
        'Stdnum\\Registry\\UnsupportedIdentifiers::{closure}@1' => 'a row of the declared-but-unsupported table, which its sort compares: built from constants',
    ];

    /** The most values {@see carried()} reads in one argument: a larger one is a finding, never a pass. */
    public const READ_LIMIT = 250_000;

    /**
     * The forms a part of the input can take in an argument: as written, trimmed and
     * upper-cased, its letters and digits only, without a two-letter prefix, its digits
     * only, and — for a Codice Fiscale — with omocodia letters read back as digits.
     *
     * @return array<string, string>
     */
    public static function forms(string $input): array
    {
        $upper = strtoupper(trim($input));
        $compact = (string) preg_replace('/[^A-Z0-9]/', '', $upper);
        $forms = ['as written' => strtoupper($input), 'trimmed' => $upper, 'compact' => $compact];
        if (preg_match('/^[A-Z]{2}/', $compact) === 1) {
            $forms['without prefix'] = substr($compact, 2);
        }
        $digits = (string) preg_replace('/\D/', '', $input);
        if ($digits !== '') {
            $forms['digits'] = $digits;
        }
        if (strlen($compact) === 16) {
            $omocodia = ['L' => '0', 'M' => '1', 'N' => '2', 'P' => '3', 'Q' => '4', 'R' => '5', 'S' => '6', 'T' => '7', 'U' => '8', 'V' => '9'];
            $canonical = $compact;
            foreach ([6, 7, 9, 10, 12, 13, 14] as $i) {
                $canonical[$i] = $omocodia[$canonical[$i]] ?? $canonical[$i];
            }
            if ($canonical !== $compact) {
                $forms['de-omocodised'] = $canonical;
            }
        }

        return array_filter($forms, static fn (string $form): bool => $form !== '');
    }

    /**
     * Where `$arg` carries a part of the input — by position, never by value — or null.
     *
     * A string of two or more letters and digits that occurs in a form of the input; a
     * string holding a form of the input of four or more characters; an integer of two
     * or more digits that occurs in the input's digits, or a year (1800-2299) ending in two
     * of them; a float whose whole part is such an integer; a calendar date at midnight other
     * than the reference instant (a decoded birth date); the same inside an array (its keys
     * too), a backed enum, an object's properties (read by an array cast: no method of the
     * object is called; a dynamic property's name too), and a closure — the object it is
     * bound to and the variables it uses. The search goes as deep as the value does, each
     * object read once; a value of more than {@see READ_LIMIT} parts is reported as a
     * finding, never passed unread.
     *
     * @param array<string, string> $forms
     */
    public static function carried(mixed $arg, array $forms, ?DateTimeInterface $reference): ?string
    {
        $budget = self::READ_LIMIT;
        $seen = [];

        return self::search($arg, $forms, $reference, $seen, $budget);
    }

    /**
     * @param array<string, string> $forms
     * @param array<int, true> $seen the objects already read, by id
     */
    private static function search(mixed $arg, array $forms, ?DateTimeInterface $reference, array &$seen, int &$budget): ?string
    {
        if (--$budget < 0) {
            return sprintf('a value of more than %d parts, which the search does not read whole', self::READ_LIMIT);
        }
        if ($arg instanceof SensitiveParameterValue) {
            return null;
        }
        if (is_string($arg)) {
            $upper = strtoupper($arg);
            $part = (string) preg_replace('/[^A-Z0-9]/', '', $upper);
            foreach ($forms as $name => $form) {
                if (strlen($part) >= 2 && ($at = strpos($form, $part)) !== false) {
                    return sprintf('characters %d-%d of the input (%s)', $at + 1, $at + strlen($part), $name);
                }
                if (strlen($form) >= 4 && str_contains($upper, $form)) {
                    return sprintf('the input (%s, %d characters)', $name, strlen($form));
                }
            }

            return null;
        }
        if (is_int($arg)) {
            $digits = (string) abs($arg);
            if (strlen($digits) >= 2 && isset($forms['digits']) && ($at = strpos($forms['digits'], $digits)) !== false) {
                return sprintf('digits %d-%d of the input, as an integer', $at + 1, $at + strlen($digits));
            }
            // A year the library resolves from two digits of the input (a century added).
            if ($arg >= 1800 && $arg <= 2299 && isset($forms['digits']) && ($at = strpos($forms['digits'], sprintf('%02d', $arg % 100))) !== false) {
                return sprintf('a year ending in digits %d-%d of the input', $at + 1, $at + 2);
            }

            return null;
        }
        if (is_float($arg)) {
            $found = is_finite($arg) && abs($arg) < PHP_INT_MAX ? self::search((int) $arg, $forms, $reference, $seen, $budget) : null;

            return $found === null ? null : 'a float whose whole part is '.$found;
        }
        if ($arg instanceof DateTimeInterface) {
            // A date the library decodes from an identifier is a civil date, held at
            // midnight; a reference instant — the caller's, or the clock read when none is
            // given — is not a part of the input.
            $decoded = $arg->format('H:i:s.u') === '00:00:00.000000'
                && ($reference === null || $arg->format('c') !== $reference->format('c'));

            return $decoded ? 'a calendar date other than the reference instant (a decoded date)' : null;
        }
        if ($arg instanceof BackedEnum) {
            $found = self::search($arg->value, $forms, $reference, $seen, $budget);

            return $found === null ? null : 'an enum case whose value is '.$found;
        }
        if ($arg instanceof UnitEnum) {
            return null;
        }
        if ($arg instanceof Closure) {
            $function = new ReflectionFunction($arg);
            $bound = $function->getClosureThis();
            if ($bound !== null && ($found = self::search($bound, $forms, $reference, $seen, $budget)) !== null) {
                return 'a closure bound to '.$found;
            }
            foreach ($function->getStaticVariables() as $name => $used) {
                if (($found = self::search($used, $forms, $reference, $seen, $budget)) !== null) {
                    return sprintf('a closure whose $%s holds %s', $name, $found);
                }
            }

            return null;
        }
        if (is_object($arg)) {
            if (isset($seen[spl_object_id($arg)])) {
                return null;
            }
            $seen[spl_object_id($arg)] = true;
            foreach ((array) $arg as $key => $item) {
                $name = (string) preg_replace('/^\0[^\0]*\0/', '', (string) $key);
                $found = self::search($item, $forms, $reference, $seen, $budget)
                    // A dynamic property's name is data; a declared one's is code.
                    ?? (! property_exists($arg, $name) || ! (new \ReflectionProperty($arg, $name))->isDefault() ? self::search($name, $forms, $reference, $seen, $budget) : null);
                if ($found !== null) {
                    return $arg::class.'::$'.$name.' holding '.$found;
                }
            }

            return null;
        }
        if (is_array($arg)) {
            foreach ($arg as $key => $item) {
                $found = self::search($item, $forms, $reference, $seen, $budget)
                    ?? (is_string($key) ? self::search($key, $forms, $reference, $seen, $budget) : null);
                if ($found !== null) {
                    return 'an array element holding '.$found;
                }
            }
        }

        return null;
    }

    /**
     * A value as a string that two runs compare: what a trace shows of it, all the way
     * down — a SensitiveParameterValue as one token, an object by its class and properties
     * (never by its id), a closure by where it was written, its bound object and the
     * variables it uses.
     */
    public static function fingerprint(mixed $value): string
    {
        $seen = [];
        $budget = self::READ_LIMIT;

        return md5(self::canonical($value, $seen, $budget));
    }

    /** @param array<int, int> $seen */
    private static function canonical(mixed $value, array &$seen, int &$budget): string
    {
        if (--$budget < 0) {
            return '…';
        }
        if ($value instanceof SensitiveParameterValue) {
            return 'masked';
        }
        if ($value instanceof UnitEnum) {
            return $value::class.'::'.$value->name;
        }
        if ($value instanceof DateTimeInterface) {
            return $value::class.'('.$value->format('Y-m-d\TH:i:s.uP e').')';
        }
        if ($value instanceof Closure) {
            $function = new ReflectionFunction($value);

            return 'closure('.$function->getFileName().':'.$function->getStartLine().';'
                .self::canonical($function->getClosureThis(), $seen, $budget).';'
                .self::canonical($function->getStaticVariables(), $seen, $budget).')';
        }
        if (is_object($value)) {
            $id = spl_object_id($value);
            if (isset($seen[$id])) {
                return 'object#'.$seen[$id];   // a cycle: the order it was first read in
            }
            $seen[$id] = count($seen);
            $parts = [];
            foreach ((array) $value as $key => $item) {
                $parts[] = $key.'='.self::canonical($item, $seen, $budget);
            }

            return $value::class.'{'.implode(',', $parts).'}';
        }
        if (is_array($value)) {
            $parts = [];
            foreach ($value as $key => $item) {
                $parts[] = var_export($key, true).'=>'.self::canonical($item, $seen, $budget);
            }

            return '['.implode(',', $parts).']';
        }

        return get_debug_type($value).':'.var_export($value, true);
    }

    /**
     * The code path to a frame: for it and every frame above it, where it was called from
     * and what it is — files named from the library's root, closures as `{closure}`.
     *
     * @param list<array<string, mixed>> $frames the frame first, its callers after it
     */
    public static function path(array $frames, string $library): string
    {
        $steps = [];
        foreach ($frames as $frame) {
            $file = (string) ($frame['file'] ?? '-');
            $file = str_starts_with($file, $library.'/') ? substr($file, strlen($library) + 1) : basename($file);
            $steps[] = $file.':'.($frame['line'] ?? '-').':'.self::key($frame, 0);
        }

        return implode(' < ', $steps);
    }

    /** @param array<string, mixed> $frame */
    public static function isLibraryFrame(array $frame): bool
    {
        $class = $frame['class'] ?? null;
        if (is_string($class)) {
            return str_starts_with($class, 'Stdnum\\') && ! str_starts_with($class, 'Stdnum\\Tests\\');
        }

        return str_starts_with((string) $frame['function'], 'Stdnum\\');
    }

    /**
     * "Class::method@position" (position from 0), a closure written `Class::{closure}@position`
     * whatever the PHP version calls it. Not `#`: a `#` and digits after a brace or a space read
     * as an issue reference to the publication's renumbering.
     *
     * @param array<string, mixed> $frame
     */
    public static function key(array $frame, int $position): string
    {
        $function = (string) $frame['function'];
        // PHP 8.3 writes `Namespace\{closure}`, 8.4 and later `{closure:Class::method():line}`.
        if (str_contains($function, '{closure')) {
            $function = '{closure}';
        }

        return (isset($frame['class']) ? $frame['class'].'::' : '').$function.'@'.$position;
    }

    /**
     * Copy the library — src/ and resources/ — to `$dest`. With `$instrument`, the first
     * statement of every function, method and closure becomes a call to
     * `\StdnumTraceSurveyProbe::hit(<declared>, <variadic>)`, and an arrow function's body
     * `hit(…) ?? (body)`, inserted on the same line so every line number stays the
     * original's; the two arguments tell the probe how many arguments the function
     * declares, so it can tell the ones a caller passes beyond them.
     *
     * @return int the number of functions instrumented
     */
    public static function copyLibrary(string $repo, string $dest, bool $instrument): int
    {
        foreach (['src', 'resources'] as $dir) {
            $from = $repo.'/'.$dir;
            if (! is_dir($dest.'/'.$dir) && ! mkdir($dest.'/'.$dir, 0777, true)) {
                throw new RuntimeException("could not create {$dest}/{$dir}");
            }
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
            foreach ($files as $file) {
                $to = $dest.'/'.$dir.'/'.substr($file->getPathname(), strlen($from) + 1);
                if ($file->isDir()) {
                    @mkdir($to, 0777, true);
                } elseif (! copy($file->getPathname(), $to)) {
                    throw new RuntimeException('could not copy '.$file->getPathname());
                }
            }
        }
        if (! $instrument) {
            return 0;
        }

        $parser = (new ParserFactory())->createForNewestSupportedVersion();
        $finder = new NodeFinder();
        $count = 0;
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dest.'/src', FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $code = (string) file_get_contents($file->getPathname());
            $ast = $parser->parse($code) ?? [];
            $tokens = $parser->getTokens();
            $inserts = [];
            foreach ($finder->findInstanceOf($ast, Node\FunctionLike::class) as $function) {
                $declared = count($function->getParams());
                $variadic = array_filter($function->getParams(), static fn (Node\Param $p): bool => $p->variadic) !== [] ? 'true' : 'false';
                $probe = "\\StdnumTraceSurveyProbe::hit({$declared}, {$variadic})";
                if ($function instanceof Node\Expr\ArrowFunction) {
                    $inserts[$function->expr->getStartFilePos()] = '('.$probe.' ?? (';
                    $inserts[$function->expr->getEndFilePos() + 1] = '))';
                    $count++;

                    continue;
                }
                if ($function->getStmts() === null) {
                    continue; // abstract or interface: no frame of its own
                }
                $after = $function->getStartTokenPos();
                foreach ($function->getParams() as $param) {
                    $after = max($after, $param->getEndTokenPos());
                }
                $after = max($after, $function->getReturnType()?->getEndTokenPos() ?? 0);
                if ($function instanceof Node\Expr\Closure) {
                    foreach ($function->uses as $use) {
                        $after = max($after, $use->getEndTokenPos());
                    }
                }
                for ($i = $after; $tokens[$i]->text !== '{'; $i++) {
                }
                $inserts[$tokens[$i]->pos + 1] = ' '.$probe.';';
                $count++;
            }
            krsort($inserts);
            foreach ($inserts as $pos => $text) {
                $code = substr($code, 0, $pos).$text.substr($code, $pos);
            }
            file_put_contents($file->getPathname(), $code);
        }

        return $count;
    }

    /**
     * Damage one data file of a survey copy. Returns the saved original's path and
     * whether the library will see the damage (a mode-000 file stays readable to root).
     *
     * @return array{saved: string, effective: bool}
     */
    public static function damage(string $library, string $target, string $mode): array
    {
        $file = $library.'/'.self::FAULTS[$target];
        $saved = $file.'.survey-original';
        if (! rename($file, $saved)) {
            throw new RuntimeException("could not move {$file} aside");
        }
        match ($mode) {
            'missing' => null,
            'unreadable' => copy($saved, $file) && chmod($file, 0000),
            'notarray' => file_put_contents($file, "<?php\nreturn 'not a table';\n"),
            'unparsable' => file_put_contents($file, "<?php\nreturn [\n"),
            // The right keys with values of the wrong type: a table a broken build could write.
            'wrongshape' => file_put_contents($file, $target === 'belfiore'
                ? "<?php\nreturn array_fill_keys(array_keys(require ".var_export($saved, true)."), 0);\n"
                : "<?php\nreturn [['class' => 'Stdnum\\\\Surveyed\\\\Missing', 'iso' => 'zz']];\n"),
            default => throw new RuntimeException("unknown fault mode {$mode}"),
        };
        clearstatcache();

        return ['saved' => $saved, 'effective' => $mode !== 'unreadable' || ! is_readable($file)];
    }

    /** Put back the data file {@see damage()} moved aside. */
    public static function repair(string $library, string $target): void
    {
        $file = $library.'/'.self::FAULTS[$target];
        if (is_file($file)) {
            chmod($file, 0644);
            unlink($file);
        }
        if (! rename($file.'.survey-original', $file)) {
            throw new RuntimeException("could not restore {$file}");
        }
        clearstatcache();
    }
}
