<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RO\Cnp\Symfony\DependencyInjection;

use Stdnum\RO\Cnp\Symfony\CnpConstraintValidator;
use Symfony\Bundle\FullStack;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\Translation\Translator;

final class StdnumRoCnpExtension extends Extension implements PrependExtensionInterface
{
    public function prepend(#[\SensitiveParameter] ContainerBuilder $container): void
    {
        if (! $container->hasExtension('framework') || $container->hasExtension('stdnum')) {
            return; // The generic bundle already exposes the directory by convention.
        }

        // A translator section alone can enable Translation. When the host
        // omitted it, follow FrameworkBundle's own default activation guard.
        if (array_column($container->getExtensionConfig('framework'), 'translator') === []
            && (class_exists(FullStack::class) || ! ContainerBuilder::willBeAvailable('symfony/translation', Translator::class, ['symfony/framework-bundle']))) {
            return;
        }

        // Prepend so the host's paths and default directory keep precedence.
        $container->prependExtensionConfig('framework', [
            'translator' => ['paths' => [dirname(__DIR__, 4).'/Symfony/translations']],
        ]);
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
        $container
            ->register(CnpConstraintValidator::class, CnpConstraintValidator::class)
            ->setPublic(false)
            ->addTag('validator.constraint_validator');
    }
}
