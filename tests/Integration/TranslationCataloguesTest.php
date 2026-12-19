<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Localization\BundledLocales;
use Stdnum\Localization\ValidationMessages;
use Stdnum\RO\Cnp\Symfony\CnpConstraint;
use Stdnum\Semantic\RequirementFailure;
use Stdnum\Symfony\Serializer\Messages;
use Stdnum\Symfony\Validator\IdentifierValidator;
use Symfony\Component\Translation\Loader\XliffFileLoader;

it('preserves all named validator keys and the effective legacy phrase IDs in native catalogues', function (): void {
    $reasons = [
        'invalid_identifier', 'invalid_format', 'invalid_length', 'invalid_checksum', 'invalid_date',
        'invalid_component', 'unsupported_identifier_class', 'input_too_large', 'invalid_gender',
        'invalid_county', 'defunct_county', 'invalid_sequence', 'invalid_type', 'wrong_identifier_type',
    ];
    $presentation = ['unsupported_representation', 'invalid_target', 'invalid_context', 'presentation_failed', 'serializer_unavailable'];
    $english = new ValidationMessages('en');
    $requirements = array_column(RequirementFailure::cases(), 'value');
    $phrases = [
        'The value is not a valid identifier.', 'The identifier has an invalid format.',
        'The identifier has an invalid length.', 'The identifier has an invalid checksum.',
        'The identifier has an invalid date.', 'The identifier has an invalid component.',
        'This identifier belongs to an unsupported identifier class.', 'The identifier input exceeds the inspection limit.',
        'The value must be a string or a matching identifier object.', 'The identifier object has the wrong registered type.',
    ];
    $dedicated = [
        'The value is not a valid CNP: {{ reason }}.' => 'plain_cnp_invalid',
        'The CNP must encode a {{ expected_gender }} person.' => 'plain_cnp_gender_mismatch',
        'The CNP must encode an age of at least {{ min_age }}.' => 'plain_cnp_min_age',
        'The CNP must encode an age of at most {{ max_age }}.' => 'plain_cnp_max_age',
    ];
    $cnp = new CnpConstraint();
    expect([$cnp->message, $cnp->genderMessage, $cnp->minAgeMessage, $cnp->maxAgeMessage])->toBe(array_keys($dedicated));
    $legacy = (new ReflectionClass(IdentifierValidator::class))->getConstant('MESSAGES');
    expect(array_values(array_unique($legacy)))->toBe($phrases);

    foreach (BundledLocales::FILES as $locale => $path) {
        $php = require $path;
        $xlf = dirname(__DIR__, 2)."/src/Symfony/translations/validators.$locale.xlf";
        $messages = (new XliffFileLoader())->load($xlf, $locale, 'validators')->all('validators');
        foreach ($requirements as $key) {
            expect($messages[$english->message($key)])->toBe($php['plain_'.$key]);
        }
        expect($php)->toHaveCount(56)->and($messages)->toHaveCount(37);
        foreach (array_merge($reasons, $presentation, $requirements) as $key) {
            $target = $messages["stdnum.$key"];
            expect($target)->not->toBeEmpty()->and($php[$key])->not->toBeEmpty();
            if (isset($legacy[$key])) {
                expect($messages[$legacy[$key]])->toBe($target);
            } else {
                $slot = in_array($key, $requirements, true) ? 'plain_'.$key : $key;
                expect($php[$slot])->toBe($target);
            }
            if ($locale === 'en') {
                expect(Messages::text(null, $key))->toBe($target);
            }
        }
        foreach ($dedicated as $phrase => $slot) {
            expect($messages[$phrase])->toBe($php[$slot]);
        }
    }
});

it('describes a refusal without a validity verdict', function (): void {
    $load = static fn (string $locale): array => (new XliffFileLoader())
        ->load(dirname(__DIR__, 2)."/src/Symfony/translations/validators.$locale.xlf", $locale)->all('messages');
    expect($load('en')['The value is not a valid identifier.'])->toBe('The identifier could not be validated.')
        ->and($load('en')['stdnum.input_too_large'])->toBe('The input is too long to check.');
});

it('allows Romanian checksum wording for alphanumeric controls', function (): void {
    $load = static fn (string $locale): array => (new XliffFileLoader())
        ->load(dirname(__DIR__, 2)."/src/Symfony/translations/validators.$locale.xlf", $locale)->all('messages');
    expect($load('ro')['The identifier has an invalid checksum.'])->toBe('Suma de control a identificatorului este incorectă.');
});
