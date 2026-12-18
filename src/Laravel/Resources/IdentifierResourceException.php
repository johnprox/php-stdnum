<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Laravel\Resources;

use Stdnum\Laravel\Validation\Messages;
use UnexpectedValueException;

/** Safe presentation data failure; original inputs and exceptions are never retained. */
final class IdentifierResourceException extends UnexpectedValueException
{
    public function __construct(public readonly string $reason, public readonly ?string $type = null)
    {
        $messageKey = $reason === 'invalid_type' && $type === null ? 'identifier_object_required' : $reason;
        parent::__construct(Messages::resource($type ?? '', $messageKey));
    }
}
