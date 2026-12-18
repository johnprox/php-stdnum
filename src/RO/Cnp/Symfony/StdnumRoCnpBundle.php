<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RO\Cnp\Symfony;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

/**
 * Symfony bundle entry point. The container extension is resolved via the
 * framework convention `DependencyInjection\StdnumRoCnpExtension`.
 *
 * No Flex recipe ships for this package, so register the bundle manually in
 * `config/bundles.php`:
 *
 *   Stdnum\RO\Cnp\Symfony\StdnumRoCnpBundle::class => ['all' => true],
 */
final class StdnumRoCnpBundle extends Bundle
{
    public function build(#[\SensitiveParameter] ContainerBuilder $container): void
    {
        if (! $container->hasExtension('framework') || $container->hasExtension('stdnum') || ! $container->hasParameter('kernel.bundles_metadata')) {
            return;
        }

        // Let Symfony discover translations at this bundle's position. A
        // translator.paths entry would outrank every application bundle and
        // could enable Translation when the host omitted its configuration.
        $bundles = $container->getParameter('kernel.bundles_metadata');
        $parameters = $container->getParameterBag();
        $name = $this->getName();
        if (! is_array($bundles) || ! is_array($bundles[$name] ?? null)
            || ($bundles[$name]['path'] ?? null) !== $parameters->escapeValue($this->getPath())) {
            return;
        }

        $bundles[$name]['path'] = $parameters->escapeValue(dirname(__DIR__, 3).'/Symfony');
        $container->setParameter('kernel.bundles_metadata', $bundles);
    }
}
