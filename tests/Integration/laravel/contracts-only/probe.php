<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Illuminate\Container\Container;
use Illuminate\Contracts\Validation\ValidationRule;
use Stdnum\Laravel\Resources\IdentifierResourceException;
use Stdnum\Laravel\Rules\IdentifierRule;
use Stdnum\RO\Cnp\Laravel\CnpRule;

require $argv[1];

if (! interface_exists(ValidationRule::class) || class_exists(Container::class)) {
    throw new RuntimeException('The standalone rule check requires Illuminate contracts without the concrete container.');
}

$generic = IdentifierRule::for('ro.cnp');
$dedicated = new CnpRule();
$oversized = str_repeat('x', 129);
$sizeMessage = 'The value in :attribute is too long to check.';

foreach ([
    [$generic, 'x', 'The :attribute has an invalid format.'],
    [$generic, $oversized, $sizeMessage],
    [$dedicated, 'x', 'The :attribute is not a valid CNP.'],
    [$dedicated, 42, 'The :attribute must be a string.'],
    [$dedicated, $oversized, $sizeMessage],
] as [$rule, $value, $expected]) {
    $messages = [];
    $rule->validate('number', $value, static function (string $message) use (&$messages): void {
        $messages[] = $message;
    });
    if ($messages !== [$expected]) {
        throw new RuntimeException('Unexpected standalone validation message for '.$rule::class.': '.$expected);
    }
}

// The bundled label must also work without Illuminate Support.
if ((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage() !== 'The identifier has an incorrect input type.') {
    throw new RuntimeException('Unexpected standalone Resource message.');
}

echo "Standalone Laravel rule messages passed.\n";
