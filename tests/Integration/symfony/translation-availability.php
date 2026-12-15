<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Composer\InstalledVersions;
use Stdnum\RO\Cnp\Symfony\CnpConstraint;
use Stdnum\Tests\Integration\SymfonyApplication\Kernel;
use Symfony\Bundle\FullStack;

// Run in an isolated PHP process. A registered vendor directory would add
// its real installed.php to the model through InstalledVersions::reload().
$vendor = getenv('STDNUM_SYMFONY_ENV').'/vendor';
$loader = require $vendor.'/autoload.php';
$loader->unregister();
spl_autoload_register([$loader, 'loadClass']);
require __DIR__.'/Kernel.php';

$packages = require $vendor.'/composer/installed.php';
if (isset($packages['versions']['symfony/translation'])) {
    $packages['versions']['symfony/translation']['dev_requirement'] = true;
}
$packages['versions']['symfony/framework-bundle']['dev_requirement'] = $argv[1] === 'both-dev';
$fullStack = in_array($argv[1], ['full-stack', 'symfony-root'], true);
if ($fullStack) {
    class_alias(Kernel::class, FullStack::class);
}
if ($argv[1] === 'symfony-root') {
    $packages['root']['name'] = 'symfony/symfony';
}
InstalledVersions::reload($packages);
if (InstalledVersions::getAllRawData() !== [$packages] || class_exists(FullStack::class) !== $fullStack) {
    throw new RuntimeException('Contaminated package metadata or FullStack fixture.');
}

$messages = [];
foreach (['new', 'old'] as $mode) {
    $kernel = new Kernel($mode, translation: null, locale: 'ro');
    try {
        $kernel->boot();
        $validator = $kernel->getContainer()->get('stdnum_test.validator');
        $messages[$mode] = (string) $validator->validate('malformed', new CnpConstraint())[0]->getMessage();
    } finally {
        $kernel->shutdown();
    }
}

echo json_encode($messages, JSON_THROW_ON_ERROR);
