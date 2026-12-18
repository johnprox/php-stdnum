<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

// Reproduce the source-adjudicated corpus from independent pre-code GB vectors.
// No validator/Faker call or external-oracle measurement supplies an expectation.
require dirname(__DIR__, 2).'/vendor/autoload.php';

use Stdnum\Tests\GB\Vat\TestVectors;

$rows = [];
foreach (TestVectors::VALID as $name => [$input]) {
    $note = $name === 'BMF-published-format-illustration'
        ? 'BMF November 2020, printed pages8–9: published GB VAT arithmetic/format illustration434031494; not evidence of issued or current registration.'
        : 'Independent arithmetic or grammar specimen from the frozen pre-code vectors; broader historical-domain policy and retained suffix 000 are explicit. Synthetic/supplied arithmetic anchors, not issued-registration evidence or measured external-oracle verdicts.';
    $rows[] = ['input' => $input, 'valid' => true, 'note' => $note];
}
foreach (TestVectors::invalid() as [$input, $reason]) {
    $rows[] = ['input' => $input, 'valid' => false, 'reason' => $reason->value, 'note' => 'Frozen independent GB VAT control, GD/HA historical-series, ASCII, width, grouping or separate XI-context boundary; no external-oracle verdict or registration-status result claimed.'];
}
$json = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n";
$file = __DIR__.'/fixtures/gb-vat.json';
if (in_array('--check', $argv, true)) {
    exit(is_file($file) && file_get_contents($file) === $json ? 0 : 1);
}
if (file_put_contents($file, $json) !== strlen($json)) {
    throw new RuntimeException('Unable to write GB VAT structural fixture corpus.');
}
echo count($rows)." GB VAT fixture rows written.\n";
