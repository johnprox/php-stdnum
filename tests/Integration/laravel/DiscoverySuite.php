<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Illuminate\Foundation\PackageManifest;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Validation\Factory;
use PHPUnit\Framework\TestCase;
use Stdnum\Laravel\Rules\IdentifierRule;
use Stdnum\Laravel\StdnumServiceProvider;
use Stdnum\Registry\Registry;
use Stdnum\RO\Cnp\Laravel\CnpServiceProvider;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

final class DiscoverySuite extends TestCase
{
    public function testAllLaravelSurfaceDatasetsEqualTheRegistryAndSamples(): void
    {
        foreach (['ApplicationSuite', 'EloquentSuite', 'ResourceSuite'] as $suite) {
            require_once __DIR__.'/'.$suite.'.php';
        }
        $expected = [];
        foreach (Registry::all() as $entry) {
            $expected[$entry['id']] = $entry['class'];
        }
        ksort($expected);
        $samples = IdentifierSamples::all();
        foreach ([ApplicationSuite::class, EloquentSuite::class, ResourceSuite::class] as $surface) {
            $rows = $surface::identifiers();
            $actual = [];
            foreach ($rows as [$class, $sample]) {
                self::assertSame($samples[$class], $sample);
                $id = Registry::idFor($class);
                self::assertArrayNotHasKey($id, $actual);
                self::assertSame($class, Registry::resolve($id)['class']);
                $actual[$id] = $class;
            }
            ksort($actual);
            self::assertSame($expected, $actual);
        }
    }

    public function testManualActivationUsesTheApplicationProviderFile(): void
    {
        $app = identifierTestApp(optOut: true, manual: true);
        try {
            $file = $app->basePath('bootstrap/providers.php');
            self::assertFileExists($file, 'Manual installation must execute the documented application provider list.');
            self::assertSame([StdnumServiceProvider::class, CnpServiceProvider::class], require $file);
            self::assertNotNull($app->getProvider(StdnumServiceProvider::class));
            self::assertNotNull($app->getProvider(CnpServiceProvider::class));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testDiscoveryReadsTheInstalledComposerPackageMetadata(): void
    {
        $vendor = getenv('STDNUM_APP_VENDOR');
        self::assertIsString($vendor);
        $installed = json_decode(file_get_contents($vendor.'/composer/installed.json'), true, flags: JSON_THROW_ON_ERROR)['packages'];
        $package = array_values(array_filter($installed, static fn (array $package): bool => $package['name'] === 'php-stdnum/php-stdnum'));
        self::assertCount(1, $package);
        $expected = [CnpServiceProvider::class, StdnumServiceProvider::class];
        self::assertSame($expected, $package[0]['extra']['laravel']['providers']);
        $app = identifierTestApp();
        try {
            $providers = $app->make(PackageManifest::class)->providers();
            foreach ($expected as $provider) {
                self::assertSame(1, count(array_keys($providers, $provider, true)));
                self::assertCount(1, $app->getProviders($provider));
            }
            self::assertFileExists($app->basePath('bootstrap/cache/packages.php'));
            self::assertSame(200, submitIdentifierRequest($app, ['identifier' => IdentifierSamples::all()[\Stdnum\RO\Cnp\Cnp::class]['valid']])->getStatusCode());
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testThePackageDiscoverCommandRebuildsTheInstalledManifest(): void
    {
        $app = identifierTestApp();
        try {
            $manifest = $app->basePath('bootstrap/cache/packages.php');
            self::assertFileExists($manifest);
            unlink($manifest);
            $console = $app->make(\Illuminate\Contracts\Console\Kernel::class);
            self::assertSame(0, $console->call('package:discover'));
            self::assertFileExists($manifest);
            $packages = require $manifest;
            self::assertArrayHasKey('php-stdnum/php-stdnum', $packages);
            self::assertSame([CnpServiceProvider::class, StdnumServiceProvider::class], $packages['php-stdnum/php-stdnum']['providers']);
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testOptOutLeavesDirectRulesUsableWithoutRegisteringEitherProvider(): void
    {
        $app = identifierTestApp(optOut: true);
        try {
            self::assertNotContains(StdnumServiceProvider::class, $app->make(PackageManifest::class)->providers());
            self::assertNotContains(CnpServiceProvider::class, $app->make(PackageManifest::class)->providers());
            $factory = $app->make('validator');
            self::assertSame(Factory::class, $factory::class, 'The package never installs a replacement Validator factory.');
            $extensions = (new ReflectionProperty($factory, 'extensions'))->getValue($factory);
            self::assertArrayNotHasKey('stdnum', $extensions);
            self::assertArrayNotHasKey('cnp', $extensions);
            self::assertTrue($factory->make(['id' => IdentifierSamples::all()[\Stdnum\RO\Cnp\Cnp::class]['valid']], ['id' => [IdentifierRule::for('ro.cnp')]])->passes());
            self::assertSame('data', JsonResource::$wrap);
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testManualProvidersCanBeSelectedIndependentlyAndInEitherOrder(): void
    {
        foreach ([[StdnumServiceProvider::class], [CnpServiceProvider::class], [StdnumServiceProvider::class, CnpServiceProvider::class], [CnpServiceProvider::class, StdnumServiceProvider::class]] as $providers) {
            $app = identifierTestApp(optOut: true, manual: true, providers: $providers);
            try {
                self::assertSame($providers, require $app->basePath('bootstrap/providers.php'));
                $factory = $app->make('validator');
                $extensions = (new ReflectionProperty($factory, 'extensions'))->getValue($factory);
                $app->setLocale('ro');
                self::assertSame('identificator', $app['translator']->get('stdnum::validation.resource_label'));
                self::assertSame('Câmpul id nu conține un CNP valid.', $factory->make(['id' => '?'], ['id' => [new \Stdnum\RO\Cnp\Laravel\CnpRule()]])->errors()->first());
                foreach (['stdnum' => StdnumServiceProvider::class, 'cnp' => CnpServiceProvider::class] as $rule => $provider) {
                    $expected = in_array($provider, $providers, true);
                    self::assertSame($expected, $app->getProvider($provider) !== null);
                    self::assertSame($expected, array_key_exists($rule, $extensions));
                    if ($expected) {
                        self::assertSame('Valoarea din câmpul id este prea lungă pentru a fi verificată.', $factory->make(['id' => str_repeat('x', 129)], ['id' => [$rule === 'stdnum' ? 'stdnum:ro.cnp' : 'cnp']])->errors()->first());
                        self::assertTrue($factory->make(['id' => IdentifierSamples::all()[\Stdnum\RO\Cnp\Cnp::class]['valid']], ['id' => [$rule === 'stdnum' ? 'stdnum:ro.cnp' : 'cnp']])->passes());
                    }
                }
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testDiscoveryAndManualCoexistenceDoNotDuplicateOrReplaceRegistrations(): void
    {
        foreach ([[StdnumServiceProvider::class, CnpServiceProvider::class], [CnpServiceProvider::class, StdnumServiceProvider::class]] as $providers) {
            $app = identifierTestApp(manual: true, providers: $providers);
            try {
                $factory = $app->make('validator');
                self::assertSame(Factory::class, $factory::class);
                $extensions = new ReflectionProperty($factory, 'extensions');
                $replacers = new ReflectionProperty($factory, 'replacers');
                $before = [$extensions->getValue($factory), $replacers->getValue($factory)];
                foreach ($providers as $provider) {
                    self::assertCount(1, $app->getProviders($provider));
                    $app->register($provider);
                }
                self::assertSame($before, [$extensions->getValue($factory), $replacers->getValue($factory)]);
                self::assertArrayHasKey('stdnum', $before[0]);
                self::assertArrayHasKey('cnp', $before[0]);
                self::assertSame('data', JsonResource::$wrap);
                self::assertTrue($factory->make(['id' => IdentifierSamples::all()[\Stdnum\RO\Cnp\Cnp::class]['valid']], ['id' => ['stdnum:ro.cnp', 'cnp']])->passes());
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }
}
