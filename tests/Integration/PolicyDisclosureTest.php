<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\CliDumper;
use Symfony\Component\VarExporter\VarExporter;

it('limits personal requirement redaction to PHP debug displays', function (): void {
    $day = new DateTimeImmutable('1992-11-18 UTC');
    $sex = EncodedSex::Female;
    $policy = new PersonalRequirements(new DateTimeImmutable('2031-07-14 UTC'), birthDate: $day, sex: $sex);
    // Compare flags only, so failures do not print the expected fields.
    $visible = static fn (string $text): array => [
        str_contains($text, $day->format('Y-m-d')),
        str_contains($text, $sex->name),
    ];

    ob_start();
    var_dump($policy);
    $debug = ob_get_clean();
    expect($visible($debug))->toBe([false, false])
        ->and($visible(print_r($policy, true)))->toBe([false, false]);

    $dump = new CliDumper();
    $dump->setColors(false);
    expect($visible($dump->dump((new VarCloner())->cloneVar($policy), true)))->toBe([true, true])
        ->and($visible(VarExporter::export($policy)))->toBe([true, true])
        ->and($visible(var_export($policy, true)))->toBe([true, true])
        ->and($visible(serialize($policy)))->toBe([true, true])
        ->and(in_array($day, (array) $policy, true))->toBeTrue()
        ->and(in_array($sex, (array) $policy, true))->toBeTrue();
});
