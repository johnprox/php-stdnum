<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Composer\InstalledVersions;
use Faker\Factory;
use Faker\Generator;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\EU\Vat;
use Stdnum\FakerPHP\IdentifierProvider;
use Stdnum\Registry\Registry;
use Stdnum\RO\Cnp\Cnp;

// A physical no-dev consumer supplies its own autoloader. This probe never
// includes the checkout's autoloader or uses PHP's configurable assert().
function verify(bool $result, string $label): void
{
    if (! $result) {
        throw new RuntimeException('Failed FakerPHP consumer check: '.$label);
    }
}

function refusal(Closure $operation, string $exception): Throwable
{
    try {
        $operation();
    } catch (Throwable $error) {
        verify($error::class === $exception, 'refusal exception class');

        return $error;
    }

    throw new RuntimeException('FakerPHP consumer expected a refusal.');
}

$autoload = realpath($argv[1] ?? '');
verify($autoload !== false && basename($autoload) === 'autoload.php', 'supply the installed Composer autoloader');
require $autoload;
$vendor = dirname($autoload);
$roots = [];
foreach (['php-stdnum/php-stdnum' => IdentifierProvider::class, 'fakerphp/faker' => Generator::class] as $name => $class) {
    $installed = realpath(InstalledVersions::getInstallPath($name));
    $loaded = realpath((new ReflectionClass($class))->getFileName());
    verify($installed === $vendor.'/'.$name && str_starts_with($loaded, $installed.'/src/'), 'physical installed source '.$name);
    $roots[$name] = $installed;
}
verify(ini_get('zend.exception_ignore_args') === '0', 'exception arguments enabled for the redaction probe');

$now = new DateTimeImmutable('2026-06-15T12:00:00Z');
$faker = Factory::create('en_US');
$french = Factory::create('fr_FR');
$formatter = 'stdnumIdentifier';
$ordinary = $faker->getFormatter('firstName');
$provider = new IdentifierProvider();
$providers = $faker->getProviders();
refusal(fn () => $faker->getFormatter($formatter), InvalidArgumentException::class);
refusal(fn () => $french->getFormatter($formatter), InvalidArgumentException::class);
$faker->addProvider($provider);
verify($faker->getProviders() === [$provider, ...$providers], 'explicit per-instance registration');
verify($faker->getFormatter('firstName') === $ordinary, 'ordinary formatter retained');
verify($faker->getFormatter($formatter) === [$provider, $formatter], 'upstream cache resolution');
$fallback = new class () {
    public function stdnumIdentifier(): string
    {
        return 'application override';
    }
};
$faker->addProvider($fallback);
verify($faker->stdnumIdentifier() === 'application override', 'new provider shadows cached formatter');
$faker->addProvider($provider);
verify($faker->getFormatter($formatter) === [$provider, $formatter], 're-registration clears cached override');
verify(count($faker->getProviders()) === count($providers) + 3, 'upstream registration prepends on each call');
refusal(fn () => $french->getFormatter($formatter), InvalidArgumentException::class);
$french->addProvider(new IdentifierProvider());
verify($french->getFormatter('firstName') !== $ordinary, 'independent locale configuration');

$unsupported = [];
$selectors = [];
$nativeCount = 0;
$digest = hash_init('sha256');
$refusalMessage = 'A canonical selector with native generation support is required.';
foreach (Registry::all() as $entry) {
    $id = $entry['id'];
    $class = $entry['class'];
    verify(! isset($selectors[$id]), 'unique selector '.$id);
    $selectors[$id] = true;
    if (! is_subclass_of($class, Fakeable::class)) {
        $unsupported[] = $id;
        $faker->seed(128);
        $expectedNext = mt_rand();
        $faker->seed(128);
        $error = refusal(fn () => $faker->stdnumIdentifier($id), InvalidArgumentException::class);
        verify($error->getMessage() === $refusalMessage && mt_rand() === $expectedNext, 'unsupported before draw '.$id);

        continue;
    }
    $nativeCount++;
    foreach ([42, -17] as $seed) {
        $expected = $class::fake(seed: $seed, now: $now);
        $actual = $faker->stdnumIdentifier(selector: $id, seed: $seed, now: $now);
        $localized = $french->stdnumIdentifier($id, $seed, $now);
        verify($actual::class === $class && $localized::class === $class, 'exact native return class '.$id);
        verify($actual->compact() === $expected->compact() && $localized->compact() === $expected->compact(), 'native bytes in two locales '.$id);
        verify((string) $actual === (string) $expected && json_encode($actual, JSON_THROW_ON_ERROR) === json_encode($expected, JSON_THROW_ON_ERROR), 'native ordinary disclosure '.$id);
        hash_update($digest, $id."\0".$seed."\0".$actual->compact()."\n");
    }
}
sort($unsupported);
$reviewed = json_decode(file_get_contents(dirname(__DIR__, 3).'/resources/registry/faker-quality.json'), true, flags: JSON_THROW_ON_ERROR)['rows'];
verify(array_keys($selectors) === array_column($reviewed, 'id')
    && $nativeCount === count(array_filter($reviewed, static fn (array $row): bool => $row['missing_generation_reason'] === null))
    && $unsupported === [
    'ch.ahv', 'et.fin', 'global.bitcoin', 'global.cas_rn', 'global.eic', 'global.meid',
    'jp.individual_number', 'kr.rrn', 'ng.tax_id', 'om.passport', 'sg.fin', 'sg.nric',
], 'complete Registry and exclusion population');
verify($faker->stdnumIdentifier('ro.cnp', 42, $now)->compact() === '2700925426704', 'independent CNP anchor');
$site = $faker->stdnumIdentifier('fr.siret', 42, $now);
verify($site instanceof \Stdnum\FR\Siret && $site->toSiren()->toSiret($site->nic)->value() === $site->value(), 'fixture preserves SIRET and NIC');

$countries = explode(' ', 'AT BE BG CY CZ DE DK EE ES FI FR GR HR HU IE IT LT LU LV MT NL PL PT RO SE SI SK');
foreach ($countries as $country) {
    $id = $country === 'IT' ? 'it.partita_iva' : strtolower($country).'.vat';
    $national = $faker->stdnumIdentifier($id, seed: 42, now: $now);
    $european = Vat::fake(country: $country, seed: 42, now: $now);
    $prefix = $country === 'GR' ? 'EL' : $country;
    verify($european->delegateType() === $national::class && $european->compact() === $prefix.$national->compact(), 'national VAT delegate '.$country);
}
verify($faker->stdnumIdentifier('eu.vat', 42, $now)->compact() === Vat::fake(country: 'DE', seed: 42, now: $now)->compact(), 'stable EU default');

$stringable = new class () implements Stringable {
    public int $casts = 0;

    public function __toString(): string
    {
        $this->casts++;

        return 'ro.cnp';
    }
};
$throwing = new class () implements Stringable {
    public function __toString(): string
    {
        throw new LogicException('Selector conversion was invoked.');
    }
};
$resource = fopen('php://memory', 'r+');
verify(is_resource($resource), 'PHP resource discriminator');
$privateInput = $faker->stdnumIdentifier('global.payment_card_pan', 24, $now)->compact();
foreach ([$stringable, $throwing, new SplFileInfo('ro.cnp'), $resource, [], new stdClass(), true, 7, 7.5, null,
    'RO.CNP', Cnp::class, '\\'.Cnp::class, '', 'unknown.type', "ro.cnp\n", $privateInput] as $input) {
    foreach ([$provider, $faker] as $caller) {
        $faker->seed(512);
        $expectedNext = mt_rand();
        $faker->seed(512);
        $error = refusal(fn () => $caller->stdnumIdentifier($input), InvalidArgumentException::class);
        verify($error->getMessage() === $refusalMessage && $error->getPrevious() === null && mt_rand() === $expectedNext, 'fixed refusal before draw');
        // Inspect library-owned frames. FakerPHP and the caller own their arguments.
        $seen = 0;
        foreach ($error->getTrace() as $frame) {
            if (str_starts_with($frame['class'] ?? '', 'Stdnum\\')) {
                verify($frame['class'] === IdentifierProvider::class && $frame['args'][0] instanceof SensitiveParameterValue, 'protected selector in provider trace');
                $seen++;
            }
        }
        verify($seen === 1, 'library trace discriminator');
    }
}
fclose($resource);
verify($stringable->casts === 0, 'Faker dispatch never converts a rejected selector');

// Both upstream versions seed global MT and reseed it from the destructor.
// Retain the same generator and compare the complete mixed sequence twice.
$sequence = static function (bool $useProvider) use ($faker, $now): array {
    $faker->seed(62891);

    return [
        $faker->firstName(),
        ($useProvider ? $faker->stdnumIdentifier('ro.cnp', seed: -17, now: $now) : Cnp::fake(seed: -17, now: $now))->compact(),
        $faker->numberBetween(0, 100000),
        ($useProvider ? $faker->stdnumIdentifier('ro.cnp', now: $now) : Cnp::fake(now: $now))->compact(),
        ($useProvider ? $faker->stdnumIdentifier('ro.cnp', seed: null, now: $now) : Cnp::fake(seed: null, now: $now))->compact(),
        mt_rand(),
        $faker->firstName(),
    ];
};
verify($sequence(true) === $sequence(false), 'seeded native and ordinary Faker interleaving');
verify($faker->stdnumIdentifier('ro.cnp', -17, $now)->compact() === $faker->stdnumIdentifier('ro.cnp', 0x100000000 - 17, $now)->compact(), 'signed 32-bit wrapping');
foreach (['explicit', 'omitted', 'null'] as $mode) {
    $faker->seed(731);
    $seed = $mode === 'explicit' ? -9 : mt_rand(0, 0x7fffffff);
    $expectedNext = mt_rand();
    $faker->seed(731);
    $actual = match ($mode) {
        'explicit' => $faker->stdnumIdentifier('ro.cnp', seed: -9, now: $now),
        'omitted' => $faker->stdnumIdentifier('ro.cnp', now: $now),
        'null' => $faker->stdnumIdentifier('ro.cnp', seed: null, now: $now),
    };
    verify(mt_rand() === $expectedNext && $actual->compact() === Cnp::fake(seed: $seed, now: $now)->compact(), 'native global draws '.$mode);
}
$past = new DateTimeImmutable('1799-12-31 UTC');
$expectedError = refusal(fn () => Cnp::fake(now: $past), InvalidArgumentException::class);
$faker->seed(433);
$expectedNext = mt_rand();
$faker->seed(433);
$error = refusal(fn () => $faker->stdnumIdentifier('ro.cnp', now: $past), InvalidArgumentException::class);
verify($error->getMessage() === $expectedError->getMessage() && mt_rand() === $expectedNext, 'native reference-date refusal');

foreach (['fr.siren', 'ro.cnp', 'ro.passport', 'global.payment_card_pan'] as $id) {
    $actual = $faker->stdnumIdentifier($id, 13, $now);
    $raw = $actual->compact();
    verify($actual->value() === $raw, 'native explicit disclosure '.$id);
    verify((string) $actual === $raw && $actual->jsonSerialize() === $raw, 'native canonical output '.$id);
    verify(unserialize(serialize($actual))->compact() === $raw, 'native serialization '.$id);
    $unique = $faker->unique()->stdnumIdentifier($id, 13, $now);
    verify($unique::class === $actual::class && $unique->compact() === $raw, 'upstream unique wrapper '.$id);
    if ($actual instanceof SensitiveIdentifier) {
        verify(! str_contains(print_r($actual, true), $raw), 'native redacted diagnostics '.$id);
    }
}

echo json_encode([
    'php' => PHP_VERSION, 'fakerphp' => InstalledVersions::getPrettyVersion('fakerphp/faker'),
    'fakerphp_reference' => InstalledVersions::getReference('fakerphp/faker'),
    'installed_sources' => $roots, 'selectors' => count($selectors), 'fakeable' => $nativeCount,
    'unsupported' => $unsupported, 'eu_delegates' => count($countries), 'native_output_sha256' => hash_final($digest),
], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)."\n";
