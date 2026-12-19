<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\InvalidReason;
use Stdnum\GenericInvalidReason;
use Stdnum\InputRejection;
use Stdnum\Localization\BundledLocales;
use Stdnum\Localization\MessageLocales;
use Stdnum\Localization\ValidationMessages;
use Stdnum\MissingResourceException;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\RO\Cnp\Enum\InvalidCnpReason;
use Stdnum\RO\Cnp\Exception\InvalidCnpException;
use Stdnum\Tests\Contract\CharacterLocales;
use Stdnum\TravelDocument\Td3\InvalidTd3Reason;
use Symfony\Component\Process\Process;

enum ForeignDisplayReason: string implements InvalidReason
{
    case InvalidChecksum = 'invalid_checksum';
}

it('exposes an immutable presenter with explicit locale selection', function (): void {
    expect(class_exists(ValidationMessages::class))->toBeTrue();
    $reflection = new ReflectionClass(ValidationMessages::class);
    expect($reflection->isFinal())->toBeTrue()
        ->and($reflection->isReadOnly())->toBeTrue()
        ->and($reflection->getConstructor()->getNumberOfRequiredParameters())->toBe(1);

    $original = 'First.';
    $messages = new ValidationMessages(locale: 'en', overrides: ['en' => ['invalid_format' => &$original]]);
    $original = 'Changed.';
    expect($messages->message(reason: 'invalid_format', parameters: []))->toBe('First.');
});

it('routes all typed failures by case with separate overrides for sensitive CNP components', function (): void {
    $cases = [
        'invalid_identifier' => [],
        'invalid_format' => [GenericInvalidReason::InvalidFormat, InvalidCnpReason::InvalidFormat, InvalidTd3Reason::InvalidCharacter],
        'invalid_length' => [GenericInvalidReason::InvalidLength, InvalidTd3Reason::InvalidLength],
        'invalid_checksum' => [
            GenericInvalidReason::InvalidChecksum, InvalidCnpReason::InvalidChecksum,
            InvalidTd3Reason::InvalidDocumentNumberCheckDigit, InvalidTd3Reason::InvalidBirthDateCheckDigit,
            InvalidTd3Reason::InvalidExpiryDateCheckDigit, InvalidTd3Reason::InvalidOptionalDataCheckDigit,
            InvalidTd3Reason::InvalidCompositeCheckDigit,
        ],
        'invalid_component' => [
            GenericInvalidReason::InvalidComponent, InvalidTd3Reason::InvalidDocumentCode,
            InvalidTd3Reason::InvalidIssuingAuthority, InvalidTd3Reason::InvalidName,
            InvalidTd3Reason::InvalidNationality, InvalidTd3Reason::InvalidSex,
        ],
        'invalid_date' => [GenericInvalidReason::InvalidDate, InvalidCnpReason::InvalidDate, InvalidTd3Reason::InvalidBirthDate, InvalidTd3Reason::InvalidExpiryDate],
        'invalid_gender' => [InvalidCnpReason::InvalidGender],
        'invalid_county' => [InvalidCnpReason::InvalidCounty],
        'defunct_county' => [InvalidCnpReason::DefunctCounty],
        'invalid_sequence' => [InvalidCnpReason::InvalidSequence],
        'unsupported_identifier_class' => [GenericInvalidReason::UnsupportedIdentifierClass],
        'input_too_large' => [InputRejection::TooLarge],
        'requirement_mismatch' => [],
        'requirement_unavailable' => [],
        'cnp.invalid' => [],
        'cnp.gender_mismatch' => [],
    ];
    foreach (BundledLocales::FILES as $locale => $path) {
        $catalogue = require $path;
        $presenter = new ValidationMessages(str_replace('_', '-', $locale));
        foreach ($cases as $id => $reasons) {
            $slot = match ($id) {
                'invalid_county', 'defunct_county', 'invalid_sequence', 'invalid_gender' => 'invalid_component',
                default => str_replace('.', '_', $id),
            };
            foreach ([$id, ...$reasons] as $reason) {
                expect($presenter->message($reason))->toBe($catalogue['plain_'.$slot], "$locale $id");
            }
        }
        foreach (['min_age', 'max_age'] as $bound) {
            foreach ([0, 1, 2, 17, 18, 123] as $age) {
                expect($presenter->message('cnp.'.$bound, [$bound => $age]))
                    ->toBe(str_replace('{{ '.$bound.' }}', (string) $age, $catalogue['plain_cnp_'.$bound]));
            }
        }
        $app = new ValidationMessages($locale, [$locale => ['invalid_date' => 'App.']]);
        expect($app->message(GenericInvalidReason::InvalidDate))->toBe('App.')
            ->and($app->message('invalid_checksum'))->toBe($catalogue['plain_invalid_checksum']);
    }

    $markers = array_combine(array_keys($cases), array_keys($cases));
    $messages = new ValidationMessages('en', ['en' => $markers]);
    $checked = [];
    foreach ($cases as $id => $reasons) {
        expect($messages->message($id))->toBe($id);
        foreach ($reasons as $reason) {
            expect($messages->message($reason))->toBe($id);
            $checked[] = $reason;
        }
    }
    expect($checked)->toHaveCount(28)->toEqualCanonicalizing([
        ...GenericInvalidReason::cases(), ...InvalidCnpReason::cases(), ...InputRejection::cases(), ...InvalidTd3Reason::cases(),
    ]);
});

it('keeps verdicts, non-verdicts and application policy separate in the reference locales', function (): void {
    $english = new ValidationMessages('en');
    $romanian = new ValidationMessages('ro-RO');
    foreach ([
        'invalid_identifier' => ['The identifier could not be validated.', 'Identificatorul nu a putut fi validat.'],
        'invalid_format' => ['The identifier has an invalid format.', 'Identificatorul are un format incorect.'],
        'invalid_length' => ['The identifier has an invalid length.', 'Identificatorul are o lungime incorectă.'],
        'invalid_checksum' => ['The identifier has an invalid checksum.', 'Suma de control a identificatorului este incorectă.'],
        'invalid_component' => ['The identifier has an invalid component.', 'Identificatorul conține o componentă incorectă.'],
        'invalid_date' => ['The identifier has an invalid date.', 'Identificatorul conține o dată incorectă.'],
        'unsupported_identifier_class' => ['This identifier is not supported here.', 'Acest identificator nu este acceptat aici.'],
        'input_too_large' => ['The input is too long to check.', 'Valoarea introdusă este prea lungă pentru a fi verificată.'],
        'requirement_mismatch' => ['The identifier does not meet the requirement.', 'Identificatorul nu îndeplinește cerința.'],
        'requirement_unavailable' => ['The identifier does not provide enough information to determine whether the requirement is met.', 'Identificatorul nu conține suficiente informații pentru a stabili dacă cerința este îndeplinită.'],
        'cnp.invalid' => ['The CNP could not be validated.', 'CNP-ul nu a putut fi validat.'],
        'cnp.gender_mismatch' => ['The CNP does not indicate the required sex.', 'CNP-ul nu îndeplinește cerința privind sexul.'],
    ] as $id => [$en, $ro]) {
        expect($english->message($id))->toBe($en)
            ->and($romanian->message($id))->toBe($ro)
            ->and($english->message($id))->toBe($en);
    }
    foreach (['invalid_gender', 'invalid_county', 'defunct_county', 'invalid_sequence'] as $id) {
        expect($english->message($id))->toBe('The identifier has an invalid component.')
            ->and($romanian->message($id))->toBe('Identificatorul conține o componentă incorectă.');
    }
    foreach ([0, 1, 2, 17, 18, 123] as $age) {
        expect($english->message('cnp.min_age', ['min_age' => $age]))->toBe("The age calculated from the CNP must be at least $age.")
            ->and($english->message('cnp.max_age', ['max_age' => $age]))->toBe("The age calculated from the CNP must be at most $age.")
            ->and($romanian->message('cnp.min_age', ['min_age' => $age]))->toBe("Vârsta minimă admisă (în ani) este $age.")
            ->and($romanian->message('cnp.max_age', ['max_age' => $age]))->toBe("Vârsta maximă admisă (în ani) este $age.");
    }
});

it('uses neutral requirement messages with fallback and rejects additional personal details', function (): void {
    $messages = new ValidationMessages('xx-YY', ['xx' => ['requirement_mismatch' => 'Check the details.']]);
    expect($messages->message('requirement_mismatch'))->toBe('Check the details.')
        ->and($messages->message('requirement_unavailable'))->toBe('The identifier does not provide enough information to determine whether the requirement is met.');
    foreach (['requirement_mismatch', 'requirement_unavailable'] as $id) {
        expect(fn () => $messages->message($id, ['min_age' => 17]))->toThrow(InvalidArgumentException::class)
            ->and(fn () => new ValidationMessages('en', ['en' => [$id => 'Given {{ value }}.']]))->toThrow(InvalidArgumentException::class);
    }
});

it('only displays typed reasons or public IDs and preserves diagnostics and RNG state', function (): void {
    $untrusted = new class () implements InvalidReason {
        public function __toString(): string
        {
            throw new LogicException('Foreign reasons must never be invoked.');
        }
    };
    $messages = new ValidationMessages('zz');
    $canary = 'private-input-canary';
    foreach ([
        $untrusted, ForeignDisplayReason::InvalidChecksum, $canary, 'invalid_type', 'cnp.min_age ',
        'min_age', 'invalid_gender_match', 'presentation_failed', 'plain_invalid_format', '../ro',
    ] as $other) {
        expect($messages->message($other))->toBe('The identifier could not be validated.');
    }
    foreach (InvalidTd3Reason::cases() as $td3) {
        if ($td3 !== InvalidTd3Reason::InvalidLength) {
            expect($messages->message($td3->value))->toBe('The identifier could not be validated.');
        }
    }
    try {
        Cnp::parse($canary);
        test()->fail('The synthetic input must fail.');
    } catch (InvalidCnpException $failure) {
        expect($messages->message($failure->reason))->toBe('The identifier has an invalid format.')
            ->and($failure->reason)->toBe(InvalidCnpReason::InvalidFormat)
            ->and($failure->getMessage())->toBe('CNP has invalid format: must be exactly 13 numeric digits.');
    }
    mt_srand(10);
    $expected = mt_rand();
    mt_srand(10);
    try {
        expect((new ValidationMessages('ro'))->message('cnp.gender_mismatch'))->not->toContain($canary)
            ->and(mt_rand())->toBe($expected);
    } finally {
        mt_srand();
    }
});

it('resolves partial overrides per locale before advancing to parents', function (): void {
    $overrides = [
        'ro_md' => ['invalid_gender' => 'Exact.', 'invalid_component' => 'Shared.', 'invalid_identifier' => 'Generic.'],
        'ro' => ['invalid_county' => 'Parent exact.', 'invalid_date' => 'Parent date.'],
        'en' => ['invalid_length' => 'English override.'],
        'eo' => ['invalid_date' => 'App locale.'],
    ];
    $messages = new ValidationMessages('RO-md', $overrides);
    expect($messages->message('invalid_gender'))->toBe('Exact.')
        ->and($messages->message('invalid_county'))->toBe('Shared.')
        ->and($messages->message('invalid_date'))->toBe('Parent date.')
        ->and($messages->message('invalid_length'))->toBe('Identificatorul are o lungime incorectă.')
        ->and($messages->message('foreign'))->toBe('Generic.')
        ->and($messages->message(InputRejection::TooLarge))->toBe('Valoarea introdusă este prea lungă pentru a fi verificată.')
        ->and($messages->message('unsupported_identifier_class'))->toBe('Acest identificator nu este acceptat aici.');
    $other = new ValidationMessages('eo', $overrides);
    expect($other->message('invalid_date'))->toBe('App locale.')
        ->and($other->message('invalid_length'))->toBe('English override.')
        ->and($other->message('invalid_format'))->toBe('The identifier has an invalid format.');
});

it('matches normalized app keys, compatible scripts and legacy aliases without guessing', function (): void {
    $locales = [
        'fr', 'fr_CA', 'es_419', 'zh_CN', 'zh_TW', 'sr', 'sr_Latn', 'pt', 'pt_BR', 'nb', 'nn',
        'he', 'he_IL', 'id', 'fil', 'fil_PH', 'en', 'ro',
    ];
    $overrides = [];
    foreach ($locales as $locale) {
        $overrides[$locale] = ['invalid_format' => $locale];
    }
    foreach ([
        'FR-ca' => 'fr_CA', 'fr_CH' => 'fr', 'es-419' => 'es_419', 'zh' => 'en', 'no' => 'en',
        'ZH-Hans' => 'zh_CN', 'zh-SG' => 'zh_CN', 'zh-Hant' => 'zh_TW', 'zh_HK' => 'zh_TW',
        'zh-mo' => 'zh_TW', 'zh_Hant_CN' => 'zh_TW', 'zh-Hans-tw' => 'zh_CN', 'zh_Xxxx_TW' => 'en',
        'sr-Cyrl-RS' => 'sr', 'sr-LATN-rs' => 'sr_Latn', 'sr-Arab' => 'en', 'sr_RS' => 'sr',
        'pt-PT' => 'pt', 'pt-br' => 'pt_BR', 'pt' => 'pt', 'pt-Latn-BR' => 'pt_BR', 'nb-NO' => 'nb',
        'nn-NO' => 'nn', 'iw-IL' => 'he_IL', 'iw' => 'he', 'in_ID' => 'id', 'tl' => 'fil',
        'tl-PH' => 'fil_PH', 'ro-Latn-MD' => 'ro', 'ro-Cyrl' => 'en', 'fr-Xxxx-CA' => 'en',
    ] as $locale => $expected) {
        expect((new ValidationMessages($locale, $overrides))->message('invalid_format'))->toBe($expected, $locale);
    }
    unset($overrides['sr_Latn']);
    $overrides['sr_RS'] = ['invalid_format' => 'Regional Cyrillic.'];
    $overrides['sr_Cyrl'] = ['invalid_format' => 'Explicit Cyrillic.'];
    expect((new ValidationMessages('sr-Latn', $overrides))->message('invalid_format'))->not->toBe('sr')
        ->and((new ValidationMessages('sr-Latn-RS', $overrides))->message('invalid_format'))->not->toBeIn(['sr', 'Regional Cyrillic.', 'Explicit Cyrillic.'])
        ->and((new ValidationMessages('sr-Cyrl-RS', $overrides))->message('invalid_format'))->toBe('Explicit Cyrillic.');
    $overrides['zh-hant'] = ['invalid_format' => 'Script.'];
    $overrides['zh-Hans'] = ['invalid_format' => 'Simplified.'];
    $overrides['he-Hebr'] = ['invalid_format' => 'Alias script.'];
    expect((new ValidationMessages('zH_hAnT_cN', $overrides))->message('invalid_format'))->toBe('Script.')
        ->and((new ValidationMessages('zh-Hans-SG', $overrides))->message('invalid_format'))->toBe('Simplified.')
        ->and((new ValidationMessages('iw-Hebr-IL', $overrides))->message('invalid_format'))->toBe('Alias script.');
    foreach (['zh', 'no', 'iw_IL', 'in_ID', 'tl_PH', 'zh_Hant_CN', 'sr_Latn_RS'] as $exact) {
        $overrides[$exact] = ['invalid_format' => 'Exact.'];
        expect((new ValidationMessages($exact, $overrides))->message('invalid_format'))->toBe('Exact.');
    }
});

it('keeps bounded, deduplicated parent chains independent of which resources are installed', function (): void {
    expect(MessageLocales::candidates('pt-BR'))->toBe(['pt_BR', 'pt', 'en'])
        ->and(MessageLocales::candidates('pt-PT'))->toBe(['pt_PT', 'pt', 'en'])
        ->and(MessageLocales::candidates('sr_Latn_RS'))->toBe(['sr_Latn_RS', 'sr_Latn', 'en'])
        ->and(MessageLocales::candidates('zh-Hant-CN'))->toBe(['zh_Hant_CN', 'zh_Hant', 'zh_TW', 'en'])
        ->and(MessageLocales::candidates('zh-SG'))->toBe(['zh_SG', 'zh_CN', 'en'])
        ->and(MessageLocales::candidates('zh'))->toBe(['zh', 'en'])
        ->and(MessageLocales::candidates('no'))->toBe(['no', 'en'])
        ->and(MessageLocales::candidates('en'))->toBe(['en']);
});

it('rejects path-like or malformed locale tags without echoing caller data', function (): void {
    foreach ([
        '', 'e', 'engl', 'en ', 'en--GB', 'en_', 'a1', '123', 'es_41', 'éç', 'en.UTF-8', "ro\n",
        "en\0", '../ro', 'php://input', '/tmp', 'en\\ro', 'en_US_Latn', 'en_US_xyz', str_repeat('x', 5000),
    ] as $bad) {
        expect(fn () => new ValidationMessages($bad))->toThrow(InvalidArgumentException::class, 'Invalid validation message locale.')
            ->and(fn () => new ValidationMessages('en', [$bad => []]))->toThrow(InvalidArgumentException::class);
    }
});

it('preserves lexical colons, combining marks and script joiners in overrides', function (string $locale, string $text): void {
    $messages = new ValidationMessages($locale, [$locale => ['cnp.invalid' => $text]]);
    expect($messages->message('cnp.invalid'))->toBe($text);
})->with([
    ['sv', 'CNP:n kunde inte valideras.'],
    ['fi', 'CNP:tä ei voitu vahvistaa.'],
    ['fa', "بررسی نمی\u{200c}شود"],
    ['hi', "क्\u{200d}ष"],
    ['bn', "ক্\u{200c}ষ"],
    ['ar', 'رَقْم'],
    ['he', 'שָׁלוֹם'],
    ['km', "ភាសា\u{200b}ខ្មែរ"],
    ['th', "ภาษา\u{200b}ไทย"],
    ['lo', "ພາສາ\u{200b}ລາວ"],
    ['my', "မြန်မာ\u{200b}စာ"],
    ['mn', "ᠠ\u{180b}"],
    ['ja', "漢\u{e0100}"],
]);

it('rejects misplaced breaks, directional controls and hidden tokens', function (string $text): void {
    expect(fn () => new ValidationMessages('km', ['km' => ['invalid_date' => $text]]))
        ->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
})->with([
    "\u{200b}ខ្មែរ", "ខ្មែរ\u{200b}", "ខ្មែរ\u{200b}\u{200b}ខ្មែរ", "ខ្មែរ\u{200b}ไทย",
    "\u{17b6}\u{200b}ខ្មែរ", "ខ្មែរ។\u{200b}ខ្មែរ", "ខ្មែរ\u{200b}។", "ខ្មែរ\u{200b}\u{17b6}", "x\u{200b}y", "CNP:in\u{200b}put",
    "\u{061c}نص", "\u{200f}שלום", "\u{200e}abc", "\u{2066}abc\u{2069}", "\u{202d}abc",
    "CNP:in\u{034f}put", "CNP:in\u{fe0f}put", "CNP:in\u{3164}put", "CNP:in\u{0301}put",
]);

it('rejects placeholders disguised as suffixes or added to a bound', function (): void {
    foreach ([
        'CNP:input', 'CNP:InputValue', 'CNP:ATTRIBUTE', 'CNP:min_age', "CNP:in\u{200d}put",
        'CNP :unknown', 'CNP {{min_age}}', 'CNP %value%', 'CNP {{ reason }}',
    ] as $bad) {
        expect(fn () => new ValidationMessages('fi', ['fi' => ['cnp.invalid' => $bad]]))
            ->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
    }
    foreach (['CNP:n', 'CNP:n {{min_age}}', 'CNP:n {{ min_age }} {{ min_age }}', 'CNP:n {{ min_age }}:input'] as $bad) {
        expect(fn () => new ValidationMessages('fi', ['fi' => ['cnp.min_age' => $bad]]))
            ->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
    }
});

it('recognizes reserved override tokens independently of the character locale', function (): void {
    CharacterLocales::exercise(static function (): void {
        foreach ([
            'CNP:INPUT', 'CNP:InputValue', 'CNP:INDEx', 'CNP:POSITION', 'CNP:ATTRIbute', 'CNP:REQUIREMENT',
            "CNP:I\u{200d}nput", "CNP:rea\u{017f}on", "CNP:\u{212a}_id",
        ] as $bad) {
            expect(fn () => new ValidationMessages('fi', ['fi' => ['cnp.invalid' => $bad]]))
                ->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
        }

        // U+00DD is Ý, even where the single byte DD represents a dotted capital I.
        foreach (['CNP:n', 'CNP:tä', 'CNP:Ýnput'] as $literal) {
            $messages = new ValidationMessages('fi', ['fi' => ['cnp.invalid' => $literal]]);
            expect($messages->message('cnp.invalid'))->toBe($literal);
        }
    });
});

it('keeps token boundaries after age parameters and join controls', function (string $text): void {
    expect(fn () => new ValidationMessages('fi', ['fi' => ['cnp.min_age' => $text]]))
        ->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
})->with(['{{ min_age }}:unknown', "CNP\u{200d}:unknown {{ min_age }}"]);

it('rejects overrides made entirely of fillers, blanks or unattached marks', function (string $blank): void {
    expect(fn () => new ValidationMessages('en', ['en' => ['invalid_date' => $blank]]))
        ->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
})->with([
    "\u{3164}", "\u{2800}", "\u{115f}", "\u{1160}", "\u{ffa0}",
    "\u{034f}", "\u{0301}", "\u{093e}", "\u{20dd}", "\u{fe0f}",
    "\u{a0}\u{3164}\u{200c}\u{0301}\u{2800}", "\u{200b}", "\u{3000}",
]);

it('validates even unused overrides before accepting a configuration', function (): void {
    foreach ([
        ['EN-au' => [], 'en_AU' => []], [1 => []], ['fr' => false], ['fr' => [1 => 'Bad.']],
        ['fr' => ['unknown' => 'Bad.']], ['fr' => ['invalid_character' => 'Bad.']], ['fr' => ['plain_invalid_date' => 'Bad.']],
        ['fr' => ['cnp.min_age' => 'Missing.']], ['fr' => ['cnp.min_age' => '{{ max_age }}']],
        ['fr' => ['cnp.max_age' => '{{ max_age }} {{ max_age }}']],
        ['fr' => ['cnp.min_age' => '{{ min_age }} {{ value }}']],
    ] as $bad) {
        expect(fn () => new ValidationMessages('en', $bad))->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
    }
    foreach ([null, false, 1, [], new stdClass(), '', '  ', "\u{a0}", "\xff", "bad\0", "\u{202e}canary", '<em>Bad</em>', ':input', '%value%', '{{ reason }}', '{{ min_age }}'] as $bad) {
        expect(fn () => new ValidationMessages('en', ['en' => ['invalid_date' => $bad]]))
            ->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
    }
});

it('preserves joiners used in writing systems while refusing invisible or multiline overrides', function (): void {
    foreach (["\u{200c}\u{200d}", "line\u{2028}break", "line\u{2029}break"] as $bad) {
        expect(fn () => new ValidationMessages('en', ['en' => ['invalid_date' => $bad]]))
            ->toThrow(InvalidArgumentException::class, 'Invalid validation message overrides.');
    }
    $text = "A\u{200c}B\u{200d}C";
    $messages = new ValidationMessages('zz', ['zz' => ['invalid_date' => $text]]);
    expect($messages->message('invalid_date'))->toBe($text);
});

it('keeps malformed caller data out of package diagnostics and their argument lists', function (): void {
    $previous = ini_set('zend.exception_ignore_args', '0');
    try {
        foreach ([
            fn () => new ValidationMessages('../private-canary'),
            fn () => new ValidationMessages('en', ['en' => ['invalid_format' => '{{ private-canary }}']]),
            fn () => (new ValidationMessages('en'))->message('private-canary', ['unexpected' => 'private-canary']),
        ] as $fail) {
            try {
                $fail();
                test()->fail('Invalid configuration must throw.');
            } catch (InvalidArgumentException $error) {
                expect($error->getMessage())->not->toContain('private-canary');
                $checked = 0;
                foreach ($error->getTrace() as $frame) {
                    if (str_starts_with($frame['class'] ?? '', 'Stdnum\\Localization\\')) {
                        foreach ($frame['args'] as $argument) {
                            expect($argument)->toBeInstanceOf(SensitiveParameterValue::class);
                            ++$checked;
                        }
                    }
                }
                expect($checked)->toBeGreaterThan(0);
            }
        }
    } finally {
        ini_set('zend.exception_ignore_args', $previous);
    }
});

it('requires exactly one matching integer bound on age messages only', function (): void {
    $messages = new ValidationMessages('eo', ['eo' => [
        'cnp.min_age' => '{{ min_age }} minimum.',
        'cnp.max_age' => 'Maximum {{ max_age }}.',
    ]]);
    expect($messages->message('cnp.min_age', ['min_age' => 0]))->toBe('0 minimum.')
        ->and($messages->message('cnp.max_age', ['max_age' => 137]))->toBe('Maximum 137.');
    foreach ([
        ['cnp.min_age', []], ['cnp.max_age', []], ['cnp.min_age', ['max_age' => 18]],
        ['cnp.max_age', ['max_age' => 17, 'min_age' => 18]], ['cnp.min_age', [18]],
        ['cnp.min_age', ['min_age' => '18']], ['cnp.min_age', ['min_age' => 18.0]],
        ['cnp.max_age', ['max_age' => true]], ['cnp.max_age', ['max_age' => null]],
        ['invalid_identifier', ['value' => 'canary']], [GenericInvalidReason::InvalidFormat, ['min_age' => 0]],
        ['unknown', ['unknown' => 'canary']],
    ] as [$id, $parameters]) {
        expect(fn () => $messages->message($id, $parameters))->toThrow(InvalidArgumentException::class, 'Invalid validation message parameters.');
    }
});

it('loads only required files and distinguishes missing resources from missing entries', function (): void {
    $root = sys_get_temp_dir().'/stdnum-messages-'.bin2hex(random_bytes(8));
    mkdir($root.'/src/Localization', 0700, true);
    mkdir($root.'/resources/lang/ro', 0700, true);
    mkdir($root.'/resources/lang/en', 0700, true);
    $index = $root.'/src/Localization/BundledLocales.php';
    $en = $root.'/resources/lang/en/validation.php';
    $ro = $root.'/resources/lang/ro/validation.php';
    $probe = <<<'PHP'
        require $argv[1];
        require $argv[2];
        $presenter = new Stdnum\Localization\ValidationMessages('ro', ['ro' => ['invalid_date' => 'Override.']]);
        try {
            echo $presenter->message($argv[3]);
        } catch (Stdnum\MissingResourceException $error) {
            echo $error::class.' '.basename(dirname($error->path));
        }
        PHP;
    $run = static function (string $id) use ($probe, $index): string {
        $process = new Process([PHP_BINARY, '-r', $probe, '--', dirname(__DIR__, 2).'/vendor/autoload.php', $index, $id]);

        return $process->mustRun()->getOutput();
    };
    try {
        copy(dirname(__DIR__, 2).'/src/Localization/BundledLocales.php', $index);
        expect($run('invalid_date'))->toBe('Override.')
            ->and($run('invalid_format'))->toBe(MissingResourceException::class.' ro');
        file_put_contents($ro, "<?php return ['plain_invalid_format' => 'First.', 'plain_invalid_length' => ''];");
        expect($run('invalid_format'))->toBe('First.')
            ->and($run('invalid_length'))->toBe(MissingResourceException::class.' en');
        file_put_contents($ro, "<?php return ['plain_invalid_format' => false];");
        file_put_contents($en, "<?php return ['plain_invalid_length' => 'Fallback.', 'plain_invalid_format' => 'Format.'];");
        expect($run('invalid_format'))->toBe('Format.')
            ->and($run('invalid_length'))->toBe('Fallback.')
            ->and($run('input_too_large'))->toBe(MissingResourceException::class.' en');
    } finally {
        foreach ([$index, $en, $ro] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        foreach (['src/Localization', 'src', 'resources/lang/ro', 'resources/lang/en', 'resources/lang', 'resources', ''] as $directory) {
            rmdir($root.'/'.$directory);
        }
    }
});

it('keeps Serbian regional overrides on the requested or default script', function (): void {
    $overrides = [
        'sr' => ['invalid_date' => 'Cyrillic.', 'invalid_length' => 'Cyrillic.'],
        'sr_Latn' => ['invalid_date' => 'Latin.'],
        'sr_ME' => ['invalid_length' => 'Regional Latin.'],
        'sr_Cyrl_ME' => ['invalid_date' => 'Exact Cyrillic.'],
        'en' => ['invalid_date' => 'English.', 'invalid_length' => 'English.'],
    ];
    $bundled = require BundledLocales::FILES['sr_Latn'];
    $regional = new ValidationMessages('SR-me', $overrides);
    $latin = new ValidationMessages('sr-Latn-ME', $overrides);
    $cyrillic = new ValidationMessages('sr-Cyrl-ME', $overrides);
    expect($regional->message('invalid_date'))->toBe('Latin.')
        ->and($regional->message('invalid_length'))->toBe('Regional Latin.')
        ->and($latin->message('invalid_date'))->toBe('Latin.')
        ->and($latin->message('invalid_length'))->toBe($bundled['plain_invalid_length'])
        ->and($cyrillic->message('invalid_date'))->toBe('Exact Cyrillic.')
        ->and($cyrillic->message('invalid_length'))->toBe('Cyrillic.')
        ->and((new ValidationMessages('sr-Arab-ME', $overrides))->message('invalid_length'))->toBe('English.');
    unset($overrides['sr_Latn']);
    expect((new ValidationMessages('sr_ME', $overrides))->message('invalid_date'))->toBe($bundled['plain_invalid_date']);
});

it('tries legacy and canonical tags at each compatible level of specificity', function (string $legacy, string $canonical, string $script, string $region): void {
    $legacyOnly = new ValidationMessages("$legacy-$region", [$legacy => ['invalid_date' => 'Legacy.']]);
    expect($legacyOnly->message('invalid_date'))->toBe('Legacy.');
    $overrides = [
        $legacy => ['invalid_format' => 'Legacy.', 'invalid_length' => 'Legacy.'],
        $canonical => ['invalid_format' => 'Canonical.', 'invalid_date' => 'Canonical.'],
        "$legacy-$region" => ['invalid_checksum' => 'Exact region.', 'invalid_identifier' => 'Legacy region.'],
        "$canonical-$region" => ['invalid_checksum' => 'Canonical region.', 'invalid_length' => 'Canonical region.', 'cnp.invalid' => 'Canonical region.'],
        "$legacy-$script" => ['invalid_length' => 'Legacy script.'],
        "$canonical-$script" => ['invalid_length' => 'Canonical script.', 'invalid_checksum' => 'Canonical script.'],
        "$legacy-$script-$region" => ['invalid_component' => 'Exact script and region.'],
        "$canonical-$script-$region" => ['invalid_component' => 'Canonical script and region.', 'invalid_date' => 'Canonical script and region.'],
        'en' => ['invalid_format' => 'English.'],
    ];
    $regional = new ValidationMessages("$legacy-$region", $overrides);
    $explicit = new ValidationMessages("$legacy-$script-$region", $overrides);
    expect($regional->message('invalid_format'))->toBe('Legacy.')
        ->and($regional->message('invalid_date'))->toBe('Canonical.')
        ->and($regional->message('invalid_checksum'))->toBe('Exact region.')
        ->and($regional->message('invalid_length'))->toBe('Canonical region.')
        ->and($explicit->message('invalid_length'))->toBe('Legacy script.')
        ->and($explicit->message('invalid_checksum'))->toBe('Canonical script.')
        ->and($explicit->message('invalid_format'))->toBe('Legacy.')
        ->and($explicit->message('invalid_component'))->toBe('Exact script and region.')
        ->and($explicit->message('invalid_date'))->toBe('Canonical script and region.')
        ->and($explicit->message('invalid_identifier'))->toBe('Legacy region.')
        ->and($explicit->message('cnp.invalid'))->toBe('Canonical region.')
        ->and((new ValidationMessages("$legacy-Xxxx-$region", $overrides))->message('invalid_format'))->toBe('English.')
        ->and((new ValidationMessages($legacy, $overrides))->message('invalid_format'))->toBe('Legacy.')
        ->and((new ValidationMessages($canonical, $overrides))->message('invalid_format'))->toBe('Canonical.');
})->with([
    ['iw', 'he', 'Hebr', 'IL'],
    ['in', 'id', 'Latn', 'ID'],
    ['tl', 'fil', 'Latn', 'PH'],
]);
