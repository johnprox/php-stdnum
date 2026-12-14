<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Laravel\Resources;

use InvalidArgumentException;
use Stdnum\Laravel\Validation\Messages;

/** Invalid presentation configuration, distinct from rejected identifier data. */
final class IdentifierResourceConfigurationException extends InvalidArgumentException
{
    public function __construct(public readonly string $reason, public readonly ?string $type = null)
    {
        parent::__construct(Messages::resource($type ?? '', $reason));
    }
}
