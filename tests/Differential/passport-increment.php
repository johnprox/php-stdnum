<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

// Bounded increment comparison, not the exhaustive CommonSet/Faker campaigns.
// Run through verification_storage.py command; BASE must be a disposable copy.
use Stdnum\Tests\Differential\Arm;
use Stdnum\Tests\Differential\CommonSet\Projection;
use Stdnum\Tests\Differential\IncrementFakers;
use Stdnum\Tests\Differential\IncrementPartition;
use Stdnum\Tests\Differential\Runner;
use Stdnum\Tests\Differential\SemanticIncrement;

require_once __DIR__.'/Arm.php';
require_once __DIR__.'/Runner.php';
require_once __DIR__.'/IncrementPartition.php';
require_once __DIR__.'/IncrementFakers.php';
require_once __DIR__.'/SemanticIncrement.php';
require_once __DIR__.'/CommonSet/Projection.php';
set_error_handler(static function (int $level, string $message, string $file, int $line): never {
    throw new ErrorException($message, 0, $level, $file, $line);
});

/** Each child installs its own source autoloader; no vendor tree is shared. */
function incrementCapture(Arm $arm, string $stage, array $configuration = []): array
{
    $raw = Arm::runPhp($arm->bootstrapCode()."\n".'$incrementStage = '.var_export($stage, true).';'
        .'$configuration = '.var_export($configuration, true).'; require '.var_export(__FILE__, true).';');
    if (strlen($raw) > 32 * 1024 * 1024) {
        throw new RuntimeException('Increment child exceeded the 32MiB observation budget.');
    }

    return json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
}

/** Apply, read back and restore actual BASE bytes around an observation. */
function incrementControl(Arm $base, array $fault, Closure $observe): array
{
    [$relative, $from, $to] = $fault;
    $path = $base->root.'/'.$relative;
    $original = file_get_contents($path);
    if (substr_count($original, $from) !== 1 || $from === $to) {
        throw new RuntimeException('Increment control anchor is absent, ambiguous or unchanged.');
    }
    $before = $observe();
    $mutated = str_replace($from, $to, $original);
    try {
        file_put_contents($path, $mutated);
        if (file_get_contents($path) !== $mutated || $mutated === $original) {
            throw new RuntimeException('Increment control bytes did not change exactly.');
        }
        $after = $observe();
    } finally {
        file_put_contents($path, $original);
        if (file_get_contents($path) !== $original) {
            throw new RuntimeException('Increment control bytes did not restore exactly.');
        }
    }
    if ($before === $after || $before !== $observe()) {
        throw new RuntimeException('Increment control was invisible or restoration changed observations.');
    }

    return ['file' => $relative, 'changed_bytes' => true, 'discriminated' => true, 'exact_restored' => true];
}

if (isset($incrementStage)) {
    $entries = Stdnum\Registry\Registry::all();
    $classes = $configuration['classes'] ?? array_column($entries, 'class');
    $selection = Projection::select($classes, $armRoot);
    if ($incrementStage === 'catalog') {
        require $armRoot.'/tests/Integration/Fixtures/IdentifierSamples.php';
        $methods = $interfaces = [];
        foreach ($classes as $class) {
            $reflection = new ReflectionClass($class);
            $interfaces[$class] = $reflection->getInterfaceNames();
            sort($interfaces[$class], SORT_STRING);
            foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                $methods[$class][$method->getName()] = SemanticIncrement::signature($method);
            }
            ksort($methods[$class]);
        }
        $result = ['entries' => $entries, 'methods' => $methods, 'interfaces' => $interfaces, 'paths' => $selection['paths'],
            'samples' => Stdnum\Tests\Integration\Fixtures\IdentifierSamples::all(),
            'kinds' => array_map(static fn (Stdnum\Kind $kind): string => $kind->value, Stdnum\Kind::cases())];
    } elseif ($incrementStage === 'surface') {
        $result = SemanticIncrement::surface($armRoot, $classes);
    } elseif ($incrementStage === 'provenance') {
        $result = Stdnum\Registry\Provenance::all();
    } elseif ($incrementStage === 'eu_members') {
        $result = array_column(Stdnum\Region::EU->members(), 'value');
    } elseif ($incrementStage === 'faker_metadata') {
        $result = json_decode(file_get_contents($armRoot.'/resources/registry/faker-quality.generated.json'), true, flags: JSON_THROW_ON_ERROR);
    } elseif ($incrementStage === 'faker') {
        $result = [];
        foreach ($classes as $class) {
            if (! is_a($class, Stdnum\Contract\Fakeable::class, true)) {
                continue;
            }
            $wantsNow = in_array('now', array_map(static fn (ReflectionParameter $p): string => $p->getName(), (new ReflectionMethod($class, 'check'))->getParameters()), true);
            foreach (['2024-02-29 12:00:00 UTC', '2026-06-15 12:00:00 UTC'] as $date) {
                foreach ([0, 1, 42, -1, -42, 2147483648, 4294967295, 4294967296, PHP_INT_MIN, PHP_INT_MAX, null] as $seed) {
                    $now = new DateTimeImmutable($date);
                    mt_srand(1453);
                    $number = $class::fake(seed: $seed, now: $now);
                    $next = mt_rand();
                    $reason = $wantsNow ? $class::check($number->value(), now: $now) : $class::check($number->value());
                    if ($reason !== null) {
                        throw new RuntimeException('Increment Faker produced an invalid value.');
                    }
                    $result[] = [$class, $date, $seed, $number->value(), $next];
                }
            }
        }
    } elseif ($incrementStage === 'detection') {
        require __DIR__.'/Probe.php';
        putenv('STDNUM_PROJECT_OBSERVATIONS');
        $out = fopen($configuration['output'], 'xb');
        $count = Stdnum\Tests\Differential\Probe::detectionSurface($configuration['corpus'], $out);
        fclose($out);
        if ($count !== (count($configuration['compared_kinds']) + 1 + (int) (getenv('STDNUM_COMPARE_GLOBAL_SCOPE') === '1')) * (count($configuration['corpus']) + 1)
            || filesize($configuration['output']) > 32 * 1024 * 1024) {
            throw new RuntimeException('Full detection observation is incomplete or over budget.');
        }
        $result = ['count' => $count, 'sha256' => hash_file('sha256', $configuration['output'])];
    } elseif ($incrementStage === 'profile-inputs') {
        require_once $armRoot.'/tests/Contract/InvalidInputs.php';
        $head = $armRoot;
        $result = [...array_values(Stdnum\Tests\Contract\InvalidInputs::SAMPLES), ...require $armRoot.'/'.$configuration['recipe']];
    } elseif ($incrementStage === 'faker-options') {
        $result = require __DIR__.'/faker-options.php';
    } elseif ($incrementStage === 'td3') {
        require __DIR__.'/../TravelDocument/Td3/TestData.php';
        $upper = Stdnum\Tests\TravelDocument\Td3\TestData::UPPER;
        $lower = Stdnum\Tests\TravelDocument\Td3\TestData::LOWER;
        $result = [];
        foreach ([[$upper, $lower], [$upper, substr_replace($lower, '7', 43, 1)],
            [strtolower($upper), $lower], [substr($upper, 1), $lower],
            [$upper, substr_replace($lower, 'X', 20, 1)], [$upper, substr_replace($lower, '0', 9, 1)],
            [$upper, Stdnum\Tests\TravelDocument\Td3\TestData::lower(number: 'A00000000')]] as [$a, $b]) {
            $reason = Stdnum\TravelDocument\Td3::check($a, $b);
            $number = Stdnum\TravelDocument\Td3::tryParse($a, $b);
            $result[] = [$reason?->name, $number?->rawLines(), $number?->getDocumentNumber(),
                $number?->getBirthDate()->value(), $number?->getExpiryDate()->value(), json_encode($number, JSON_THROW_ON_ERROR)];
        }
    } else {
        throw new RuntimeException('Unknown increment observation stage.');
    }
    echo json_encode($result, JSON_THROW_ON_ERROR), "\n";
    exit(0);
}

if (! in_array($argc, [4, 5, 6], true) || getenv('STDNUM_VERIFY_WORKSPACE') === false) {
    throw new RuntimeException('Usage under managed storage: passport-increment.php BASE_TREE HEAD_TREE NEW_SUMMARY_JSON [--unchanged-registry [--new-fakers=ID,... | --additive-semantics | --additive-methods] | EXPECTED_NEW_IDS [EXPECTED_APPENDED_KINDS]]');
}
$base = new Arm($argv[1], 'base');
$head = new Arm($argv[2], 'head');
if (file_exists($base->root.'/.git') || is_link($argv[1]) || $base->root === $head->root || str_starts_with($base->root, $head->root.'/') || str_starts_with($head->root, $base->root.'/')) {
    throw new RuntimeException('Increment arms must be distinct physical source trees.');
}
$managed = realpath((string) getenv('STDNUM_VERIFY_WORKSPACE'));
$summaryDirectory = realpath(dirname($argv[3]));
if ($managed === false || $summaryDirectory === false || ! str_starts_with($summaryDirectory.'/', $managed.'/')) {
    throw new RuntimeException('The increment summary must stay inside its managed workspace.');
}
$lock = fopen($base->root.'/.passport-increment.lock', 'c+');
if (! flock($lock, LOCK_EX | LOCK_NB)) {
    throw new RuntimeException('Another increment process owns this disposable BASE.');
}
$paths = [$base->verifyResolvesOwnTree(), $head->verifyResolvesOwnTree()];
$before = incrementCapture($base, 'catalog');
$after = incrementCapture($head, 'catalog');
$old = array_column($before['entries'], 'class');
$added = array_values(array_diff(array_column($after['entries'], 'class'), $old));
$oldRows = array_column($before['entries'], null, 'class');
$newRows = array_column($after['entries'], null, 'class');
$unchanged = ($argv[4] ?? null) === '--unchanged-registry';
$newFakerIds = [];
if ($unchanged && str_starts_with($argv[5] ?? '', '--new-fakers=')) {
    $newFakerIds = explode(',', substr($argv[5], strlen('--new-fakers=')));
    if (count(array_unique($newFakerIds)) !== count($newFakerIds) || array_diff($newFakerIds, array_column($before['entries'], 'id')) !== []) {
        throw new RuntimeException('Expected distinct canonical baseline IDs for the native Faker additions.');
    }
}
$appendedKinds = ! $unchanged && $argc === 6 ? explode(',', $argv[5]) : [];
$semantic = $unchanged && ($argv[5] ?? null) === '--additive-semantics';
$methodsOnly = $unchanged && ($argv[5] ?? null) === '--additive-methods';
if ($unchanged && $argc === 6 && $newFakerIds === [] && !$semantic && !$methodsOnly) {
    throw new RuntimeException('Unexpected interface addition for the unchanged Registry.');
}
if ($old === [] || ($added === []) !== $unchanged || [...$before['kinds'], ...$appendedKinds] !== $after['kinds']) {
    throw new RuntimeException('Unexpected Registry population or Kind sequence for the selected increment.');
}
if ($methodsOnly && incrementCapture($base, 'surface') !== incrementCapture($head, 'surface')) {
    throw new RuntimeException('A public property, core method or interface changed.');
}
foreach ($old as $class) {
    $headMethods = $after['methods'][$class] ?? null;
    $contracts = [
        $before['methods'][$class],
        $before['interfaces'][$class],
        $headMethods,
        $after['interfaces'][$class] ?? null,
    ];
    $preserved = match (true) {
        $methodsOnly => SemanticIncrement::methodsOnly(...$contracts, class: $class),
        $semantic => SemanticIncrement::preserved(...$contracts),
        default => IncrementFakers::contractsMatch(...$contracts, added: in_array($oldRows[$class]['id'], $newFakerIds, true)),
    };
    if (($oldRows[$class] ?? null) !== ($newRows[$class] ?? null) || ! $preserved) {
        throw new RuntimeException('A baseline metadata row or public method signature changed.');
    }
}
// Existing three-argument callers select national passports. Named increments
// must match the complete set of newly registered identities exactly.
if ($unchanged) {
    if ($old !== array_column($after['entries'], 'class') || $before['samples'] !== $after['samples']) {
        throw new RuntimeException('Scalar declaration order or integration samples changed.');
    }
} elseif ($argc >= 5) {
    $expected = explode(',', $argv[4]);
    $actual = array_map(static fn (string $class): string => $newRows[$class]['id'], $added);
    sort($actual, SORT_STRING);
    sort($expected, SORT_STRING);
    if ($expected !== $actual) {
        throw new RuntimeException('The registered additions differ from the selected increment.');
    }
}
foreach ($added as $class) {
    if ($argc === 4 && ! preg_match('/^Stdnum\\\\[A-Z]{2}\\\\Passport$/D', $class)) {
        throw new RuntimeException('This targeted tool supports additive national passports only.');
    }
}
$originalFakers = array_keys(array_filter(
    $before['interfaces'],
    static fn (array $interfaces): bool => in_array(Stdnum\Contract\Fakeable::class, $interfaces, true)
));
$newFakers = array_column(array_filter($oldRows, static fn (array $row): bool => in_array($row['id'], $newFakerIds, true)), 'class');
if ($unchanged) {
    $euMembers = $newFakerIds === [] ? [] : incrementCapture($base, 'eu_members');
    $reviewedPolicies = $newFakerIds === [] ? [] : json_decode(
        file_get_contents($head->root.'/resources/registry/faker-quality.json'),
        true,
        flags: JSON_THROW_ON_ERROR
    )['rows'];
    $headMetadata = incrementCapture($head, 'faker_metadata');
    $metadataMatches = static fn (): array => [$semantic ? SemanticIncrement::metadata(
        incrementCapture($base, 'faker_metadata'),
        $headMetadata,
        $after
    ) : IncrementFakers::metadataMatch(
        incrementCapture($base, 'faker_metadata'),
        $headMetadata,
        $before['entries'],
        $originalFakers,
        $newFakerIds,
        $before['interfaces'],
        $euMembers,
        $reviewedPolicies
    )];
    if ($metadataMatches() !== [true]) {
        throw new RuntimeException('Native generation metadata changed outside the declared addition.');
    }
}
$corpus = ['', '?', str_repeat('0', 129)];
$profile = getenv('STDNUM_COMPARISON_PROFILE');
if ($profile !== false) {
    $profiles = [
        'ar-cbu' => 'tests/AR/Cbu/comparison-inputs.php',
        'ar-cvu' => 'tests/AR/Cvu/comparison-inputs.php',
        'br' => 'tests/BR/comparison-inputs.php',
        'centraleuropeancompanyidentifiers' => 'tests/CentralEuropeanCompanyIdentifiers/comparison-inputs.php',
        'eucompanyidentifiers' => 'tests/EuCompanyIdentifiers/comparison-inputs.php',
        'global-securities' => 'tests/Global/Securities/comparison-inputs.php',
        'global-sedol' => 'tests/Global/Sedol/comparison-inputs.php',
        'in' => 'tests/IN/comparison-inputs.php',
        'mx-clabe' => 'tests/MX/Clabe/comparison-inputs.php',
        'paymentreferences' => 'tests/PaymentReferences/comparison-inputs.php',
    ];
    if (! isset($profiles[$profile])) {
        throw new RuntimeException('Unknown comparison profile: '.$profile);
    }
    $corpus = [...$corpus, ...incrementCapture($head, 'profile-inputs', ['recipe' => $profiles[$profile]])];
}
foreach ([$before['samples'], $after['samples']] as $samples) {
    foreach ($samples as $row) {
        array_push($corpus, ...array_values($row));
    }
}
foreach ($added as $class) {
    if (! isset($after['samples'][$class])) {
        throw new RuntimeException('Missing independently selected increment sample.');
    }
    if (! str_ends_with($class, '\\Passport')) {
        continue; // Canonical, alternate and near-miss inputs already came from IdentifierSamples.
    }
    $country = explode('\\', $class)[1];
    $fixture = $head->root.'/tests/'.$country.'/Passport/expectations.generated.json';
    if (is_file($fixture)) {
        $cases = json_decode(file_get_contents($fixture), true, flags: JSON_THROW_ON_ERROR)['cases'];
    } else {
        $fixture = $head->root.'/tests/Oracle/fixtures/'.strtolower($country).'-passport.json';
        $cases = json_decode(file_get_contents($fixture), true, flags: JSON_THROW_ON_ERROR);
    }
    if (count($cases) < 16) {
        throw new RuntimeException('Incomplete national passport comparison corpus.');
    }
    foreach (array_merge(array_slice($cases, 0, 12), array_slice($cases, -4)) as $row) {
        $corpus[] = $row['input'];
    }
}
$corpus = array_values(array_unique($corpus, SORT_STRING));
sort($corpus, SORT_STRING);
$completeInputs = count($corpus);
$completeDigest = hash('sha256', json_encode($corpus, JSON_THROW_ON_ERROR));
$partition = getenv('STDNUM_INCREMENT_PARTITION');
[$corpus, $inputLimit] = IncrementPartition::select($corpus, count($old), $partition);
$classesFile = tempnam(sys_get_temp_dir(), 'passport-classes-');
$strictProbe = tempnam(sys_get_temp_dir(), 'passport-probe-');
$fullBase = tempnam(sys_get_temp_dir(), 'passport-detection-base-');
$fullHead = tempnam(sys_get_temp_dir(), 'passport-detection-head-');
unlink($fullBase);
unlink($fullHead);
try {
    file_put_contents($classesFile, json_encode($old, JSON_THROW_ON_ERROR));
    putenv('STDNUM_PROJECT_OBSERVATIONS=1');
    putenv('STDNUM_COMMON_CLASSES='.$classesFile);
    putenv('STDNUM_COMPARE_KIND_VALUES='.json_encode($before['kinds'], JSON_THROW_ON_ERROR));
    putenv($profile === false ? 'STDNUM_COMPARE_GLOBAL_SCOPE' : 'STDNUM_COMPARE_GLOBAL_SCOPE=1');
    // Existing producers record escaping throwables. This increment refuses them:
    // equal errors cannot become preservation credit. Native warning output also fails Runner.
    $probe = str_replace('} catch (\\Throwable $e) {', '} catch (\\Throwable $e) { throw $e;', file_get_contents(__DIR__.'/Probe.php'), $catches);
    if ($catches !== 4) {
        throw new RuntimeException('The strict observational wrapper needs requalification.');
    }
    file_put_contents($strictProbe, $probe);
    $runner = new Runner($base, $head, $corpus, $strictProbe, $old);
    // A disjoint measurement partition can contain no valid CNP. Include the
    // original positive control in the guard while measuring every selected input.
    $guardCorpus = $partition === false ? $corpus : array_slice(array_values(array_unique([
        $before['samples'][Stdnum\RO\Cnp\Cnp::class]['valid'], ...$corpus,
    ], SORT_STRING)), 0, $inputLimit);
    $guardRunner = new Runner($base, $head, $guardCorpus, $strictProbe, $old);
    $surfaces = [];
    foreach (['verdict', 'format', 'detection'] as $mode) {
        $guards = $guardRunner->guard($mode, count($guardCorpus));
        [$changed, $total] = $runner->compare($mode);
        if ($changed !== 0 || $total <= 0) {
            throw new RuntimeException('An original '.$mode.' observation changed.');
        }
        $surfaces[$mode] = ['observations' => $total, 'changed' => $changed, 'guards' => $guards];
    }
    if ($profile !== false) {
        $exceptionRunner = new Runner($base, $head, $corpus, __DIR__.'/CommonSet/exception-probe.php', $old);
        $guards = (new Runner($base, $head, $guardCorpus, __DIR__.'/CommonSet/exception-probe.php', $old))->guard('verdict', count($guardCorpus));
        [$changed, $total] = $exceptionRunner->compare('verdict');
        if ($changed !== 0 || $total !== count($old) * count($corpus)) {
            throw new RuntimeException('Typed exception observations differ.');
        }
        $surfaces['exception'] = ['observations' => $total, 'changed' => $changed, 'guards' => $guards];
        $optionRows = 0;
        foreach (array_chunk($originalFakers, 16) as $classes) {
            $configuration = ['classes' => $classes];
            $options = incrementCapture($base, 'faker-options', $configuration);
            if (count($options) !== 154 * count($classes) || $options !== incrementCapture($head, 'faker-options', $configuration)) {
                throw new RuntimeException('Faker option, clock, refusal or random state differs.');
            }
            $optionRows += count($options);
        }
        $source = 'src/AT/Vat.php';
        $optionControl = incrementControl(
            $base,
            [$source, '$rng = Fake::rng($seed);', '$rng = Fake::rng($seed === null ? null : $seed + 1);'],
            static fn (): array => incrementCapture($base, 'faker-options', ['classes' => [Stdnum\AT\Vat::class]])
        );
    }
    $full = [];
    foreach ([[$base, $fullBase], [$head, $fullHead]] as [$arm, $file]) {
        $full[] = incrementCapture($arm, 'detection', ['corpus' => $corpus, 'output' => $file, 'compared_kinds' => $before['kinds']]);
    }
    $a = fopen($fullBase, 'rb');
    $b = fopen($fullHead, 'rb');
    $addedMatches = 0;
    while (($line = fgets($a)) !== false) {
        $other = fgets($b);
        if ($other === false || str_contains($line.$other, 'THREW:') || ! str_ends_with($line, "\n") || ! str_ends_with($other, "\n")) {
            throw new RuntimeException('Full detection failed or was truncated.');
        }
        $left = explode("\t", rtrim($line, "\n"));
        $right = explode("\t", rtrim($other, "\n"));
        if ($left[0] === 'RESOLVE') {
            continue; // The guarded projected Runner separately compares complete resolved old sets.
        }
        if (array_slice($left, 0, 2) !== array_slice($right, 0, 2)) {
            throw new RuntimeException('Detection input or scope populations disagree.');
        }
        $addedMatches += Projection::addedCandidates($left[2] === '' ? [] : explode(',', $left[2]), $right[2] === '' ? [] : explode(',', $right[2]), $old, $added);
    }
    if (fgets($b) !== false) {
        throw new RuntimeException('Full detection has unexpected extra observations.');
    }
    fclose($a);
    fclose($b);
    $faker = incrementCapture($base, 'faker', ['classes' => $originalFakers]);
    if (count($faker) !== count($originalFakers) * 22 || $faker !== incrementCapture($head, 'faker', ['classes' => $originalFakers])) {
        throw new RuntimeException('Original Faker values, clocks or global MT state changed.');
    }
    $newFakerObservations = $newFakers === [] ? [] : incrementCapture($head, 'faker', ['classes' => $newFakers]);
    if (count($newFakerObservations) !== 22 * count($newFakerIds)) {
        throw new RuntimeException('Incomplete new native Faker observations.');
    }
    $td3 = incrementCapture($base, 'td3');
    if (count($td3) !== 7 || $td3 !== incrementCapture($head, 'td3')) {
        throw new RuntimeException('TD3 observations changed.');
    }
    $controls = [];
    if ($methodsOnly) {
        $observe = static fn (): array => incrementCapture($base, 'surface');
        $controls['public_property'] = incrementControl($base, ['src/FR/Siret.php', 'public string $nic;', 'public string|int $nic;'], $observe);
        $controls['semantic_parameter'] = incrementControl($base, ['src/Semantic/PersonalRequirements.php', 'Validator $identifier): ?RequirementFailure', 'Validator $subject): ?RequirementFailure'], $observe);
        $controls['interface_parameter'] = incrementControl($base, ['src/Contract/NationalVatNumber.php', 'fromNationalNumber(string $number)', 'fromNationalNumber(string $digits)'], $observe);
    }
    $controls['metadata'] = incrementControl($base, ['resources/registry/manifest.generated.php', "'name' => 'CNP',", "'name' => 'CNP control',"], static fn (): array => incrementCapture($base, 'catalog')['entries']);
    $controls['signatures'] = incrementControl($base, ['src/RO/Cnp/Cnp.php', 'function parse(', 'function parseControl('], static fn (): array => incrementCapture($base, 'catalog')['methods']);
    if ($newFakers !== []) {
        $first = $newFakers[0];
        $source = substr($before['paths'][$first], strlen($base->root) + 1);
        $anchor = 'public function value(): string';
        $controls['new_faker_contract'] = incrementControl(
            $base,
            [$source, $anchor, 'public static function fake(): static { throw new \LogicException(); }'.PHP_EOL.'    '.$anchor],
            static function () use ($base, $first, $after): array {
                $catalog = incrementCapture($base, 'catalog');

                return [IncrementFakers::contractsMatch($catalog['methods'][$first], $catalog['interfaces'][$first], $after['methods'][$first], $after['interfaces'][$first], true)];
            }
        );
        $controls['faker_metadata'] = incrementControl(
            $base,
            ['resources/registry/faker-quality.generated.json', '"id": "'. $oldRows[$originalFakers[0]]['id'].'",', '"id": "xx.control",'],
            $metadataMatches
        );
    }
    $controls['faker'] = incrementControl($base, ['src/Support/Fake.php', 'return new Random($seed ?? mt_rand(0, 0x7FFFFFFF));', 'return new Random(($seed ?? mt_rand(0, 0x7FFFFFFF)) ^ 1);'], static fn (): array => incrementCapture($base, 'faker', ['classes' => $originalFakers]));
    $controls['td3'] = incrementControl($base, ['src/TravelDocument/Td3.php', 'self::digit(substr($line2, 0, 9)) !== $line2[9]', 'self::digit(substr($line2, 0, 9)) === $line2[9]'], static fn (): array => incrementCapture($base, 'td3'));
    if ($unchanged) {
        $provenance = incrementCapture($base, 'provenance');
        if ($provenance === [] || $provenance !== incrementCapture($head, 'provenance')) {
            throw new RuntimeException('Baseline provenance rows changed.');
        }
        $controls['provenance'] = incrementControl($base, ['src/Registry/Provenance.php', "'id' => 'ir-passport-lexical-envelope',", "'id' => 'ir-passport-control',"], static fn (): array => incrementCapture($base, 'provenance'));
        $controls['provenance']['rows'] = count($provenance);
    }
    $summary = ['passed' => true, 'additive_semantics' => $semantic, 'additive_methods' => $methodsOnly, 'php' => PHP_VERSION, 'php_binary' => PHP_BINARY, 'roots' => [$base->root, $head->root], 'registry_paths' => $paths,
        'td3_root' => $base->root, 'baseline_native_fakers' => count($originalFakers), 'added_native_fakers' => $newFakerIds, 'added_faker_observations' => count($newFakerObservations),
        'baseline_types' => count($old), 'head_types' => count($after['entries']), 'added_classes' => $added,
        'public_methods' => array_sum(array_map('count', $before['methods'])), 'inputs' => count($corpus), 'surfaces' => $surfaces,
        'input_partition' => ['selection' => $partition === false ? 'all' : $partition,
            'complete_inputs' => $completeInputs, 'input_limit' => $inputLimit, 'complete_sha256' => $completeDigest,
            'selected_sha256' => hash('sha256', json_encode($corpus, JSON_THROW_ON_ERROR))],
        'full_detection' => $full, 'added_candidate_observations' => $addedMatches, 'faker_observations' => count($faker), 'td3_cases' => count($td3), 'controls' => $controls];
    if ($profile !== false) {
        $summary['comparison_profile'] = $profile;
        $summary['option_observations'] = $optionRows;
        $summary['controls']['faker_options'] = $optionControl;
    }
    $out = fopen($argv[3], 'xb');
    fwrite($out, json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n");
    fclose($out);
    echo json_encode($summary, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n";
} finally {
    foreach ([$classesFile, $strictProbe, $fullBase, $fullHead] as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    flock($lock, LOCK_UN);
    fclose($lock);
}
