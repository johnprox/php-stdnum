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

it('changes only the dedicated bundle resource path when it owns discovery', function (bool $framework, bool $generic, ?string $path, bool $discover): void {
    $container = new ContainerBuilder();
    if ($framework) {
        $container->registerExtension(new class () extends Symfony\Component\DependencyInjection\Extension\Extension {
            public function getAlias(): string
            {
                return 'framework';
            }

            public function load(array $configs, ContainerBuilder $container): void
            {
            }
        });
    }
    if ($generic) {
        $container->registerExtension(new Stdnum\Symfony\DependencyInjection\StdnumExtension());
    }

    $bundle = new StdnumRoCnpBundle();
    $app = ['translator' => ['paths' => ['application'], 'fallbacks' => ['ro']]];
    $container->prependExtensionConfig('framework', $app);
    $metadata = [
        'Before' => ['path' => 'early'],
        $bundle->getName() => ['path' => $path, 'namespace' => $bundle->getNamespace()],
        'After' => ['path' => 'late'],
    ];
    if ($path !== null) {
        $container->setParameter('kernel.bundles_metadata', $metadata);
    }
    $bundle->build($container);
    expect($container->getExtensionConfig('framework'))->toBe([$app]);
    if ($path === null) {
        expect($container->hasParameter('kernel.bundles_metadata'))->toBeFalse();

        return;
    }
    if ($discover) {
        $metadata[$bundle->getName()]['path'] = dirname(__DIR__, 4).'/src/Symfony';
    }
    expect($container->getParameter('kernel.bundles_metadata'))->toBe($metadata);
})->with([
    'dedicated only' => [true, false, dirname(__DIR__, 4).'/src/RO/Cnp/Symfony', true],
    'generic bundle owns discovery' => [true, true, dirname(__DIR__, 4).'/src/RO/Cnp/Symfony', false],
    'without FrameworkBundle' => [false, false, dirname(__DIR__, 4).'/src/RO/Cnp/Symfony', false],
    'without kernel metadata' => [true, false, null, false],
    'nonstandard resource path' => [true, false, 'application-resources', false],
]);
