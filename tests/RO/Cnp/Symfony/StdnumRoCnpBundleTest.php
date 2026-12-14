<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\RO\Cnp\Symfony\CnpConstraintValidator;
use Stdnum\RO\Cnp\Symfony\DependencyInjection\StdnumRoCnpExtension;
use Stdnum\RO\Cnp\Symfony\StdnumRoCnpBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;

beforeEach(function (): void {
    if (!class_exists(ContainerBuilder::class)
        || !class_exists(\Symfony\Component\HttpKernel\Bundle\Bundle::class)
    ) {
        $this->markTestSkipped('Symfony DependencyInjection / HttpKernel not installed; bundle tests skipped.');
    }
});

it('Bundle::getContainerExtension resolves StdnumRoCnpExtension by convention', function (): void {
    $bundle = new StdnumRoCnpBundle();
    expect($bundle->getContainerExtension())->toBeInstanceOf(StdnumRoCnpExtension::class);
});

it('Extension::load registers CnpConstraintValidator with the validator tag', function (): void {
    $container = new ContainerBuilder();
    $ext = new StdnumRoCnpExtension();
    $ext->load([], $container);

    expect($container->hasDefinition(CnpConstraintValidator::class))->toBeTrue();
    $def = $container->getDefinition(CnpConstraintValidator::class);
    expect($def->getTag('validator.constraint_validator'))->not->toBeEmpty();
    expect($def->isPublic())->toBeFalse();
});

it('Bundle::build does not throw on an empty container', function (): void {
    $bundle = new StdnumRoCnpBundle();
    $container = new ContainerBuilder();
    $bundle->build($container);
    expect($container)->toBeInstanceOf(ContainerBuilder::class);
});

it('leaves a container without FrameworkBundle alone', function (): void {
    $container = new ContainerBuilder();
    $container->prependExtensionConfig('framework', ['translator' => true]);
    (new StdnumRoCnpExtension())->prepend($container);
    expect($container->getExtensionConfig('framework'))->toBe([['translator' => true]]);
});

it('prepends shared resources only where needed, before application paths', function (bool $generic, bool $configured): void {
    $container = new ContainerBuilder();
    $framework = new class () extends Symfony\Component\DependencyInjection\Extension\Extension {
        public array $configs = [];

        public function getAlias(): string
        {
            return 'framework';
        }

        public function load(array $configs, ContainerBuilder $container): void
        {
            $this->configs = $configs;
        }
    };
    $container->registerExtension($framework);
    $container->registerExtension(new StdnumRoCnpExtension());
    if ($generic) {
        $container->registerExtension(new Stdnum\Symfony\DependencyInjection\StdnumExtension());
    }
    $app = $configured ? ['translator' => ['paths' => ['application'], 'fallbacks' => ['ro']]] : [];
    $container->loadFromExtension('framework', $app);
    (new Symfony\Component\DependencyInjection\Compiler\MergeExtensionConfigurationPass())->process($container);
    $shared = ['translator' => ['paths' => [dirname(__DIR__, 4).'/src/Symfony/translations']]];
    expect($framework->configs)->toBe($configured && ! $generic ? [$shared, $app] : [$app]);
})->with([
    'dedicated only' => [false, true],
    'automatic discovery by generic bundle' => [true, true],
    'Translation is dev-only in the package checkout and no translator was enabled' => [false, false],
]);

it('discovers shared resources when both FrameworkBundle and Translation are development dependencies', function (): void {
    // Model a development-only kernel without changing the test worker's Composer state.
    $probe = <<<'PHP'
        require $argv[1];
        Composer\InstalledVersions::reload([
            'root' => ['name' => 'example/application'],
            'versions' => [
                'symfony/framework-bundle' => ['dev_requirement' => true],
                'symfony/translation' => ['dev_requirement' => true],
            ],
        ]);
        $container = new Symfony\Component\DependencyInjection\ContainerBuilder();
        $container->registerExtension(new class extends Symfony\Component\DependencyInjection\Extension\Extension {
            public function getAlias(): string { return 'framework'; }
            public function load(array $configs, Symfony\Component\DependencyInjection\ContainerBuilder $container): void {}
        });
        (new Stdnum\RO\Cnp\Symfony\DependencyInjection\StdnumRoCnpExtension())->prepend($container);
        echo $container->getExtensionConfig('framework')[0]['translator']['paths'][0] ?? '';
        PHP;
    $root = dirname(__DIR__, 4);
    $process = new Symfony\Component\Process\Process([PHP_BINARY, '-r', $probe, '--', $root.'/vendor/autoload.php']);
    expect($process->mustRun()->getOutput())->toBe($root.'/src/Symfony/translations');
});
