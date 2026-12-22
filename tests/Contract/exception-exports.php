<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Global\PaymentCardPan;
use Stdnum\InvalidNumberException;
use Stdnum\Tests\Contract\ExceptionExports;

require dirname(__DIR__, 2).'/vendor/autoload.php';

if (ini_get('zend.exception_ignore_args') !== '0') {
    throw new RuntimeException('Exception exports require trace arguments.');
}

$class = $argv[1] ?? '';
$inputs = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
if (! is_array($inputs)) {
    throw new InvalidArgumentException('Expected an array of probe inputs.');
}

$checks = [];
foreach ($inputs as $input) {
    if (! is_string($input)) {
        throw new InvalidArgumentException('Expected a string probe input.');
    }
    if ($class === PaymentCardPan::class) {
        foreach (ExceptionExports::panErrors($input) as $error) {
            $export = print_r($error, true);
            $checks[] = ! str_contains($export, $input);
            $checks[] = ! str_contains($export, substr($input, 0, 12));
        }

        continue;
    }

    try {
        $class::parse($input);
        throw new LogicException('The passport input must be rejected.');
    } catch (InvalidNumberException $error) {
        $checks[] = ! str_contains(print_r($error, true), $input);
        $checks[] = ! str_contains(var_export($error, true), $input);
    }
}

echo json_encode($checks, JSON_THROW_ON_ERROR);
