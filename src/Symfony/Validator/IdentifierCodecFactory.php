<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Symfony\Validator;

use DateTimeImmutable;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Semantic\PersonalRequirements;

/** Stateless configuration boundary shared by standalone and container validation. */
final class IdentifierCodecFactory
{
    /** @param array<string, mixed> $options */
    public function create(string $type, #[\SensitiveParameter] array $options = [], ?DateTimeImmutable $now = null, #[\SensitiveParameter] ?PersonalRequirements $requirements = null): IdentifierCodec
    {
        return new IdentifierCodec($type, $options, $now, $requirements);
    }
}
