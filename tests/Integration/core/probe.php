<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Composer\InstalledVersions;
use Stdnum\Contract\Fakeable;
use Stdnum\GenericInvalidReason;
use Stdnum\Gs1\ElementString;
use Stdnum\Gs1\Representation;
use Stdnum\Gs1\Validation;
use Stdnum\IN\Vid;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Integration\IdentifierPresenter;
use Stdnum\Localization\BundledLocales;
use Stdnum\Localization\ValidationMessages;
use Stdnum\MA\Ice;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

/** Run after composer install --no-dev in an isolated copy of this consumer fixture. */
$consumer = $argv[1] ?? __DIR__;
require $consumer.'/vendor/autoload.php';
require __DIR__.'/../Fixtures/IdentifierSamples.php';

spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'Faker\\') || str_starts_with($class, 'Stdnum\\FakerPHP\\')) {
        throw new RuntimeException('Ordinary core use attempted to load optional FakerPHP integration.');
    }
}, prepend: true);

$installed = InstalledVersions::getInstallPath('php-stdnum/php-stdnum');
if ($installed === null || is_link($installed)) {
    throw new RuntimeException('The consumer must use a physical package installation.');
}
if (($argv[2] ?? null) === '--prove-source-comparison') {
    $execute = static function () use ($consumer): array {
        $process = proc_open([PHP_BINARY, __FILE__, $consumer], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        if (! is_resource($process)) {
            throw new RuntimeException('Cannot execute the independent consumer probe.');
        }
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        return [proc_close($process), $stdout, $stderr];
    };
    [$controlExit, $controlOutput] = $execute();
    $control = json_decode($controlOutput, true, flags: JSON_THROW_ON_ERROR);
    if ($controlExit !== 0 || $control['counts']['registered'] !== count(IdentifierSamples::all())) {
        throw new RuntimeException('The consumer control did not execute all registered types.');
    }
    $target = $installed.'/src/AT/Vat.php';
    $before = file_get_contents($target);
    $originalHash = hash('sha256', $before);
    try {
        file_put_contents($target, $before."\n// Deliberate source comparison control.\n");
        $faultHash = hash_file('sha256', $target);
        if ($faultHash === $originalHash) {
            throw new RuntimeException('The deliberate source change did not apply.');
        }
        [$faultExit, $faultOutput, $faultError] = $execute();
        if ($faultExit === 0 || ! str_contains($faultError, 'does not match the current source snapshot')) {
            throw new RuntimeException('The source comparison failed to discriminate the applied change.');
        }
    } finally {
        file_put_contents($target, $before);
        if (file_get_contents($target) !== $before) {
            throw new RuntimeException('The consumer source was not restored byte-for-byte.');
        }
    }
    [$restoredExit, $restoredOutput] = $execute();
    $restored = json_decode($restoredOutput, true, flags: JSON_THROW_ON_ERROR);
    if ($restoredExit !== 0 || $restored['counts'] !== $control['counts']) {
        throw new RuntimeException('The restored consumer did not pass the same complete population.');
    }
    echo json_encode(['control_counts' => $control['counts'], 'original_sha256' => $originalHash, 'applied_fault_sha256' => $faultHash, 'fault_exit' => $faultExit, 'restored_sha256' => hash_file('sha256', $target), 'restored_counts' => $restored['counts']], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR).PHP_EOL;
    exit(0);
}
$sourceRoot = realpath($installed.'/src');
if ($sourceRoot === false) {
    throw new RuntimeException('The installed package has no source tree.');
}
$installationRoot = realpath($installed);
if ($installationRoot === false || $sourceRoot !== $installationRoot.'/src' || is_link($installed.'/src')) {
    throw new RuntimeException('The consumer source tree escaped its physical installation.');
}
$runtime = json_decode(file_get_contents($consumer.'/runtime-sha256.json'), true, flags: JSON_THROW_ON_ERROR);
foreach ($runtime as $name => $digest) {
    $file = $installed.'/'.$name;
    if (! is_file($file) || is_link($file) || hash_file('sha256', $file) !== $digest) {
        throw new RuntimeException('The production installation does not match the current source snapshot.');
    }
}
$sourceFiles = count($runtime);
if ($sourceFiles < 300) {
    throw new RuntimeException('The source comparison observed an incomplete population.');
}
$graph = [];
foreach (InstalledVersions::getInstalledPackages() as $package) {
    if (! in_array($package, ['php-stdnum/php-stdnum', 'php-stdnum/core-consumer'], true)) {
        throw new RuntimeException('Unexpected production dependency: '.$package);
    }
    $graph[] = $package;
}
$classes = array_column(Registry::all(), 'class');
$fixtures = IdentifierSamples::all();
if ($fixtures === [] || $classes !== array_keys($fixtures)) {
    throw new RuntimeException('The core consumer fixture population differs from the complete registry.');
}
$counts = ['registered' => 0, 'fakers' => 0, 'valid' => 0, 'normalized' => 0, 'typed' => 0, 'invalid' => 0,
    'canonical' => 0, 'masked' => 0, 'metadata' => 0];
$presenter = new IdentifierPresenter();
if ($presenter->nullable(null) !== null) {
    throw new RuntimeException('Nullable presentation manufactured an identifier.');
}
$presenterPath = realpath((new ReflectionClass($presenter))->getFileName());
if ($presenterPath !== $sourceRoot.'/Integration/IdentifierPresenter.php') {
    throw new RuntimeException('The presenter resolved outside the production installation.');
}
foreach ([IdentifierCodec::class => '/Integration/IdentifierCodec.php', Registry::class => '/Registry/Registry.php'] as $class => $relative) {
    if (realpath((new ReflectionClass($class))->getFileName()) !== $sourceRoot.$relative) {
        throw new RuntimeException('Core resolution escaped the production installation.');
    }
}
$message = ElementString::parse('(90)ABC', Representation::Parenthesized, Validation::Structural);
$scanner = $message->encode(Representation::Gs1128Scanner);
if ($scanner !== ']C190ABC'
    || ElementString::parse($scanner, Representation::Gs1128Scanner, Validation::Structural)->encode(Representation::Parenthesized) !== '(90)ABC'
    || realpath((new ReflectionClass($message))->getFileName()) !== $sourceRoot.'/Gs1/ElementString.php') {
    throw new RuntimeException('The installed GS1 parser and encoder failed the ordered conversion.');
}
$loadedFrom = [];
if (! class_exists(Vid::class) || ! method_exists(Ice::class, 'rawEnterpriseComponent')) {
    throw new RuntimeException('The installed package lacks the transient VID check or the ICE component accessor.');
}
if (realpath((new ReflectionClass(Vid::class))->getFileName()) !== $sourceRoot.'/IN/Vid.php'
    || Vid::check(str_repeat('0', 15).'2') !== null
    || Vid::check(str_repeat('0', 15).'3') !== GenericInvalidReason::InvalidChecksum) {
    throw new RuntimeException('The installed transient VID check failed its arithmetic controls.');
}
$ice = Ice::parse('000000012345678');
if ($ice->rawEnterpriseComponent() !== '000000012' || $presenter->present($ice, 'masked') !== str_repeat('*', 15)) {
    throw new RuntimeException('The installed ICE accessor or explicit masking failed.');
}
foreach (Registry::all() as $entry) {
    $class = $entry['class'];
    $path = realpath((new ReflectionClass($class))->getFileName());
    if ($path === false || ! str_starts_with($path, $sourceRoot.DIRECTORY_SEPARATOR)) {
        throw new RuntimeException('A registered class resolved outside the production installation.');
    }
    $loadedFrom[$class] = $path;
    if (Registry::resolve($entry['id'])['class'] !== $class || Registry::idFor($class) !== $entry['id']) {
        throw new RuntimeException('Stable ID resolution failed.');
    }
    $codec = new IdentifierCodec($entry['id'], now: IdentifierSamples::now());
    $sample = $fixtures[$class];
    foreach (['valid', 'normalized'] as $case) {
        $parsed = $codec->parse($sample[$case]);
        if ($parsed::class !== $class || $parsed->compact() !== $sample['canonical']) {
            throw new RuntimeException('A production parser or canonicalization contract failed.');
        }
        $counts[$case]++;
    }
    $typed = $codec->parse($codec->parse($sample['valid']));
    if ($typed::class !== $class || $typed->compact() !== $sample['canonical']) {
        throw new RuntimeException('The exact typed-object contract failed.');
    }
    $counts['typed']++;
    if ($presenter->present($typed) !== $sample['canonical']
        || $presenter->present($typed, 'canonical') !== $sample['canonical']
        || $presenter->fromString($entry['id'], $sample['normalized'], 'canonical', now: IdentifierSamples::now()) !== $sample['canonical']) {
        throw new RuntimeException('Canonical production presentation changed native canonicalization.');
    }
    $counts['canonical']++;
    $enum = (new ReflectionMethod($class, 'format'))->getParameters()[0]->getType()->getName();
    $expected = str_repeat('*', strlen($sample['canonical']));
    foreach ($enum::cases() as $case) {
        if ($case->name === 'Masked') {
            $expected = $typed->format($case);
        }
    }
    if ($presenter->present($typed, 'masked') !== $expected || $expected === $sample['canonical']) {
        throw new RuntimeException('Masked production presentation did not use the native mask or full redaction.');
    }
    $counts['masked']++;
    if ($presenter->metadata($typed) !== [] || $presenter->metadata($typed, ['type', 'iso']) !== ['type' => $entry['id'], 'iso' => $entry['iso']]) {
        throw new RuntimeException('Production presentation expanded unselected metadata.');
    }
    $counts['metadata']++;
    if ($codec->check($sample['invalid']) === null) {
        throw new RuntimeException('An independent negative control was accepted.');
    }
    $counts['invalid']++;
    $counts['registered']++;
    if (is_a($class, Fakeable::class, true)) {
        $generated = $class::fake(seed: 42, now: IdentifierSamples::now());
        if ($generated::class !== $class) {
            throw new RuntimeException('A native generator returned an unexpected type.');
        }
        $counts['fakers']++;
    }
}
$reviewed = json_decode(file_get_contents(dirname(__DIR__, 3).'/resources/registry/faker-quality.json'), true, flags: JSON_THROW_ON_ERROR)['rows'];
$expectedCounts = array_fill_keys(['registered', 'fakers', 'valid', 'normalized', 'typed', 'invalid', 'canonical', 'masked', 'metadata'], count($fixtures));
$expectedCounts['fakers'] = count(array_filter($reviewed, static fn (array $row): bool => $row['missing_generation_reason'] === null));
if ($counts !== $expectedCounts) {
    throw new RuntimeException('The core consumer executed an incomplete population.');
}
$loadedLanguages = static fn (): array => array_values(array_filter(
    get_included_files(),
    static fn (string $file): bool => str_contains($file, '/resources/lang/'),
));
if ($loadedLanguages() !== [] || class_exists(ValidationMessages::class, false)) {
    throw new RuntimeException('Core use loaded validation message resources.');
}
$messages = new ValidationMessages('ro-RO', ['ro' => ['invalid_format' => 'App override.']]);
if ((new ReflectionClass($messages))->getFileName() !== $sourceRoot.'/Localization/ValidationMessages.php'
    || $messages->message(GenericInvalidReason::InvalidFormat) !== 'App override.' || $loadedLanguages() !== []) {
    throw new RuntimeException('The isolated presenter failed its lazy application override.');
}
if ($messages->message(GenericInvalidReason::InvalidChecksum) !== 'Suma de control a identificatorului este incorectă.'
    || $loadedLanguages() !== [$installationRoot.'/resources/lang/ro/validation.php']
    || (new ValidationMessages('zz'))->message('cnp.min_age', ['min_age' => 18]) !== 'The age calculated from the CNP must be at least 18.'
    || $loadedLanguages() !== [$installationRoot.'/resources/lang/ro/validation.php', $installationRoot.'/resources/lang/en/validation.php']) {
    throw new RuntimeException('The isolated presenter failed catalogue resolution.');
}
foreach (BundledLocales::FILES as $locale => $path) {
    $expected = $installationRoot.'/resources/lang/'.$locale.'/validation.php';
    $actual = (new ValidationMessages($locale))->message(GenericInvalidReason::InvalidFormat);
    if (realpath($path) !== $expected || !in_array($expected, $loadedLanguages(), true)
        || $actual !== (require $expected)['plain_invalid_format']) {
        throw new RuntimeException('Incorrect production catalogue for '.$locale);
    }
}
foreach ([
    'Illuminate\\Foundation\\Application',
    'Illuminate\\Contracts\\Validation\\ValidationRule',
    'Illuminate\\Database\\Eloquent\\Model',
    'Symfony\\Component\\Validator\\Constraint',
    'Symfony\\Component\\Form\\Form',
    'Symfony\\Component\\Serializer\\Serializer',
    'Symfony\\Component\\Serializer\\Normalizer\\NormalizerInterface',
    'Symfony\\Component\\Serializer\\Normalizer\\DenormalizerInterface',
    'Doctrine\\DBAL\\Types\\Type',
    'Doctrine\\ORM\\EntityManager',
    'Doctrine\\Bundle\\DoctrineBundle\\DoctrineBundle',
] as $host) {
    if (class_exists($host) || interface_exists($host)) {
        throw new RuntimeException('An optional framework is available in the production consumer.');
    }
}
$optional = [];
foreach (array_merge(get_declared_classes(), get_declared_interfaces()) as $class) {
    if (preg_match('/^(Illuminate|Symfony|Doctrine|Faker)\\\\/', $class) === 1) {
        $optional[] = $class;
    }
    if (preg_match('/^Stdnum\\\\(?:Laravel|Symfony|Doctrine|FakerPHP)\\\\/', $class) === 1) {
        throw new RuntimeException('An optional adapter loaded during the core consumer probe.');
    }
}
if ($optional !== []) {
    throw new RuntimeException('An optional framework class loaded during the core consumer probe.');
}
$manifest = json_decode(file_get_contents($installed.'/composer.json'), true, flags: JSON_THROW_ON_ERROR);
if ($manifest['require'] !== ['php' => '^8.3', 'php-64bit' => '*', 'ext-ctype' => '*', 'ext-json' => '*']) {
    throw new RuntimeException('The mandatory production requirements changed.');
}
echo json_encode([
    'php' => PHP_VERSION,
    'php_binary' => PHP_BINARY,
    'production_require' => $manifest['require'],
    'counts' => $counts,
    'gs1_roundtrip' => true,
    'vid_transient_check' => true,
    'ice_enterprise_component' => true,
    'lazy_validation_messages' => true,
    'production_packages' => $graph,
    'optional_framework_classes_loaded' => $optional,
    'source_root' => $sourceRoot,
    'presenter_source' => $presenterPath,
    'byte_matching_source_files' => $sourceFiles,
    'loaded_from' => $loadedFrom,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).PHP_EOL;
