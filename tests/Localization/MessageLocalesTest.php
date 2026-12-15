<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Localization\MessageLocales;
use Stdnum\Localization\ValidationMessages;

it('drops only a compatible explicit script and keeps application precedence', function (string $language, string $script, string $region, string $other): void {
    $exact = "{$language}_{$script}_$region";
    $scripted = "{$language}_$script";
    $regional = "{$language}_$region";
    $overrides = [
        $exact => ['invalid_identifier' => 'Exact.'],
        $scripted => ['invalid_identifier' => 'Script.', 'invalid_date' => 'Script.'],
        $regional => ['invalid_date' => 'Region.', 'invalid_length' => 'Region.'],
        $language => ['invalid_length' => 'Language.', 'invalid_format' => 'Language.'],
        'en' => ['invalid_format' => 'Fallback.'],
    ];
    $messages = new ValidationMessages($exact, $overrides);
    expect(MessageLocales::candidates($exact))->toBe([$exact, $scripted, $regional, $language, 'en'])
        ->and(MessageLocales::candidates($scripted))->toBe([$scripted, $language, 'en'])
        ->and($messages->message('invalid_identifier'))->toBe('Exact.')
        ->and($messages->message('invalid_date'))->toBe('Script.')
        ->and($messages->message('invalid_length'))->toBe('Region.')
        ->and($messages->message('invalid_format'))->toBe('Language.')
        ->and((new ValidationMessages("$language-$other-$region", $overrides))->message('invalid_format'))->toBe('Fallback.');
})->with([
    ['fr', 'Latn', 'CA', 'Cyrl'],
    ['de', 'Latn', 'DE', 'Arab'],
    ['az', 'Latn', 'AZ', 'Arab'],
    ['bs', 'Latn', 'BA', 'Cyrl'],
    ['uz', 'Latn', 'UZ', 'Cyrl'],
    ['mn', 'Cyrl', 'MN', 'Mong'],
    ['kk', 'Cyrl', 'KZ', 'Arab'],
    ['ky', 'Cyrl', 'KG', 'Latn'],
    ['tg', 'Cyrl', 'TJ', 'Arab'],
    ['tk', 'Latn', 'TM', 'Cyrl'],
    ['ms', 'Latn', 'MY', 'Arab'],
    ['nb', 'Latn', 'NO', 'Cyrl'],
    ['nn', 'Latn', 'NO', 'Cyrl'],
    ['ja', 'Jpan', 'JP', 'Latn'],
    ['ko', 'Kore', 'KR', 'Latn'],
]);

it('keeps regional and language parents separate when their scripts differ', function (): void {
    expect(MessageLocales::candidates('az-Latn-IR'))->toBe(['az_Latn_IR', 'az_Latn', 'az', 'en'])
        ->and(MessageLocales::candidates('az-Arab-IR'))->toBe(['az_Arab_IR', 'az_Arab', 'az_IR', 'en'])
        ->and(MessageLocales::candidates('az-Cyrl-IR'))->toBe(['az_Cyrl_IR', 'az_Cyrl', 'en'])
        ->and(MessageLocales::candidates('mn-CN'))->toBe(['mn_CN', 'mn_Mong', 'en'])
        ->and(MessageLocales::candidates('uz-AF'))->toBe(['uz_AF', 'uz_Arab', 'en'])
        ->and(MessageLocales::candidates('zz-Latn-001'))->toBe(['zz_Latn_001', 'zz_Latn', 'en'])
        ->and(MessageLocales::candidates('zz-001'))->toBe(['zz_001', 'zz', 'en']);
});
