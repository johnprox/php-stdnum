<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Integration;

use BackedEnum;
use Stdnum\Contract\InvalidReason;
use UnitEnum;

/** Machine-readable reasons and an allowlist of safe catalogue keys. */
final class ReasonCode
{
    public static function for(InvalidReason $reason): string
    {
        if ($reason instanceof BackedEnum) {
            return (string) $reason->value;
        }

        return $reason instanceof UnitEnum ? $reason->name : 'invalid_identifier';
    }

    public static function messageKey(string $code): string
    {
        return match ($code) {
            'invalid_format', 'invalid_length', 'invalid_checksum', 'invalid_date',
            'invalid_component', 'unsupported_identifier_class', 'input_too_large',
            'invalid_gender', 'invalid_county', 'defunct_county', 'invalid_sequence',
            'invalid_type', 'identifier_object_required', 'wrong_identifier_type', 'unsupported_representation',
            'requirement_mismatch', 'requirement_unavailable',
            'invalid_target', 'invalid_context', 'presentation_failed', 'serializer_unavailable' => $code,
            default => 'invalid_identifier',
        };
    }
}
