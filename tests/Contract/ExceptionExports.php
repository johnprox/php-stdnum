<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Contract;

use PHPUnit\Framework\Assert;
use RuntimeException;
use SensitiveParameter;
use Stdnum\GenericInvalidReason;
use Stdnum\Global\InvalidPaymentCardPanException;
use Stdnum\Global\PaymentCardPan;
use Symfony\Component\Process\Process;

final class ExceptionExports
{
    /**
     * print_r and var_export descend into every argument on the stack, including
     * PHPUnit's result cache of unrelated data set names. Start with a clean stack.
     * Even this caller's own arguments deliberately contain the strings we seek.
     *
     * @param  class-string  $class
     * @param  non-empty-list<string>  $inputs
     */
    public static function check(string $class, array $inputs): void
    {
        $process = new Process([
            PHP_BINARY, '-d', 'error_reporting=-1', '-d', 'zend.exception_ignore_args=0',
            __DIR__.'/exception-exports.php', $class,
        ]);
        $process->setInput(json_encode($inputs, JSON_THROW_ON_ERROR));
        if ($process->run() !== 0 || $process->getErrorOutput() !== '') {
            throw new RuntimeException('Exception export probe failed for '.$class);
        }
        // Only booleans cross back to the test runner, including on failure.
        $checks = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        if (! is_array($checks) || ! array_is_list($checks) || array_filter($checks, 'is_bool') !== $checks) {
            throw new RuntimeException('Invalid exception export report for '.$class);
        }
        // Each passport has two exports. Each of seven PAN errors and its
        // forInput result has one export checked for both the input and prefix.
        Assert::assertCount($class === PaymentCardPan::class ? 7 * 2 * 2 : count($inputs) * 2, $checks);
        foreach ($checks as $index => $safe) {
            Assert::assertTrue($safe, "Exception export check $index for $class disclosed input.");
        }
    }

    /** @return list<InvalidPaymentCardPanException> */
    public static function panErrors(#[SensitiveParameter] string $raw): array
    {
        $errors = [
            new InvalidPaymentCardPanException($raw, GenericInvalidReason::InvalidChecksum, 'Synthetic checksum failure.'),
            InvalidPaymentCardPanException::invalidFormat($raw),
            InvalidPaymentCardPanException::invalidLength($raw),
            InvalidPaymentCardPanException::invalidChecksum($raw),
            InvalidPaymentCardPanException::inputTooLarge(str_repeat($raw, 20)),
        ];
        foreach ([static fn () => new PaymentCardPan($raw), static fn () => PaymentCardPan::parse($raw)] as $parse) {
            try {
                $parse();
                Assert::fail('The synthetic final-digit fault must be rejected.');
            } catch (InvalidPaymentCardPanException $error) {
                $errors[] = $error;
            }
        }
        $copies = [];
        foreach ($errors as $error) {
            $copies[] = $error;
            $copies[] = $error->forInput($raw);
        }

        return $copies;
    }
}
