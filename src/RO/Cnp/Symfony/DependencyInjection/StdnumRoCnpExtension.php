<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RO\Cnp\Symfony\DependencyInjection;

use Stdnum\RO\Cnp\Symfony\CnpConstraintValidator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;

final class StdnumRoCnpExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $container
            ->register(CnpConstraintValidator::class, CnpConstraintValidator::class)
            ->setPublic(false)
            ->addTag('validator.constraint_validator');
    }
}
