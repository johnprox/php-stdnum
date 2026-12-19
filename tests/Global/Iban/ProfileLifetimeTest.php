<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Symfony\Component\Process\Process;

it('reads the distributed profiles once across validation, generation and lookups', function (string $first): void {
    $package = dirname(__DIR__, 3);
    $temp = sys_get_temp_dir().'/stdnum-iban-'.bin2hex(random_bytes(6));
    $source = '/src/Global/Internal/IbanProfiles.php';
    $resource = '/resources/bank/iban-profiles.generated.php';
    mkdir(dirname($temp.$source), 0700, true);
    mkdir(dirname($temp.$resource), 0700, true);
    try {
        copy($package.$source, $temp.$source);
        file_put_contents($temp.$resource, "<?php\n\$GLOBALS['reads']++;\nreturn require ".var_export($package.$resource, true).";\n");
        $probe = <<<'PROBE'
            require $argv[1].'/vendor/autoload.php';
            require $argv[2].'/src/Global/Internal/IbanProfiles.php';
            use Stdnum\Global\Iban;
            use Stdnum\Global\Internal\IbanProfiles;
            use Stdnum\Registry\Registry;
            $GLOBALS['reads'] = 0;
            $validate = static fn () => Iban::isValid('DE07401814727825685140');
            $generate = static fn () => Iban::fake('RO', 42)->countryCode() === 'RO';
            $fields = static function (): bool {
                $iban = Iban::parse('DE07401814727825685140');

                return $iban->bankIdentifier() === '40181472' && $iban->branchIdentifier() === null;
            };
            $calls = $argv[3] === 'validation' ? [$validate, $generate, $fields] : [$generate, $validate, $fields];
            $counts = [$GLOBALS['reads']];
            $outcomes = [];
            foreach ([...$calls, ...$calls, static fn () => IbanProfiles::forCountry('ZZ') === null] as $call) {
                $outcomes[] = $call();
                $counts[] = $GLOBALS['reads'];
            }
            $profile = IbanProfiles::forCountry('DE');
            $profile['length'] = -1;
            echo json_encode([$outcomes, $counts, $GLOBALS['reads'], IbanProfiles::forCountry('DE')['length'],
                class_exists(Registry::class, false)], JSON_THROW_ON_ERROR);
            PROBE;
        $process = new Process([PHP_BINARY, '-d', 'opcache.enable_cli=0', '-r', $probe, $package, $temp, $first]);
        $process->mustRun();
        expect($process->getErrorOutput())->toBe('')
            ->and(json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR))
            ->toBe([[true, true, true, true, true, true, true], [0, 1, 1, 1, 1, 1, 1, 1], 1, 22, false]);
    } finally {
        foreach ([$resource, $source] as $file) {
            if (is_file($temp.$file)) {
                unlink($temp.$file);
            }
        }
        foreach (['/resources/bank', '/resources', '/src/Global/Internal', '/src/Global', '/src', ''] as $directory) {
            rmdir($temp.$directory);
        }
    }
})->with(['validation', 'generation']);
