# Localized validation messages

Use `Stdnum\Localization\ValidationMessages` to display a failure in plain PHP. It is optional and immutable. No framework, translation service or additional runtime dependency is needed. In a [Laravel](../integrations/laravel.md#messages-and-reasons) or [Symfony](../integrations/symfony.md#messages-and-privacy) application, the native adapters use the host translator and its own fallback rules.

The package bundles [76 locales](../development/translations.md#bundled-locales) across 73 primary language codes, including all 24 official EU languages. Choose the reader's language independently of the identifier's country. English and Romanian are the references. The original messages in the other 74 locales were AI-drafted and independently AI-reviewed. The two comparison messages received AI review in all 76 locales. Fluent human review remains outstanding in every locale. We welcome corrections, especially for [open wording questions](../development/translations.md#review-and-corrections).

## Display a typed reason

After loading Composer's autoloader, check the value once. A successful check returns `null`. On failure pass the reason directly, including a reason obtained from a caught `Stdnum\InvalidNumberException`.

```php
use Stdnum\Global\Isbn10;
use Stdnum\Localization\ValidationMessages;

$messages = new ValidationMessages('ro-RO');
$reason = Isbn10::check('0-395-36341-2');
if ($reason !== null) {
    echo $messages->message($reason);
    // Suma de control a identificatorului este incorectă.
}
```

The presenter maps all 28 current typed reasons to display text. You can also supply one of the following 18 string IDs. Unknown IDs and unrecognized reasons use `invalid_identifier`. Keep the original reason for program logic.

| Failure | Public IDs |
| --- | --- |
| General or refused check | `invalid_identifier`, `unsupported_identifier_class`, `input_too_large` |
| Structure | `invalid_format`, `invalid_length`, `invalid_checksum`, `invalid_date`, `invalid_component` |
| Specific CNP components | `invalid_gender`, `invalid_county`, `defunct_county`, `invalid_sequence` |
| Contextual comparison | `requirement_mismatch`, `requirement_unavailable` |
| Dedicated CNP messages | `cnp.invalid`, `cnp.gender_mismatch`, `cnp.min_age`, `cnp.max_age` |

Only the two age IDs accept parameters. Supply exactly one integer named `min_age` or `max_age` respectively. Use these messages after your application evaluates an inclusive age policy. The presenter never parses a value or applies a policy.

```php
$messages = new Stdnum\Localization\ValidationMessages('en', [
    'en' => ['cnp.min_age' => 'Minimum age in years is {{ min_age }}.'],
]);
echo $messages->message('cnp.min_age', ['min_age' => 21]);
// Minimum age in years is 21.
```

## Display a contextual comparison

After parsing, `PersonalRequirements::failure()` returns `null` on success
or a `Stdnum\Semantic\RequirementFailure`. Pass the enum's string value to
the presenter. A mismatch means the comparison failed. Unavailable means
the identifier does not provide enough information to decide. Neither
message reveals the requirement, the identifier or its decoded fields.

```php
use Stdnum\Localization\ValidationMessages;
use Stdnum\Semantic\RequirementFailure;

$messages = new ValidationMessages('ro');
echo $messages->message(RequirementFailure::Mismatch->value);
// Identificatorul nu îndeplinește cerința.
echo $messages->message(RequirementFailure::Unavailable->value);
// Identificatorul nu conține suficiente informații pentru a stabili dacă cerința este îndeplinită.
```

[Combine a policy with French error messages](personal-requirements.md#localize-a-comparison-failure) for a working example of both outcomes.

## Application overrides

Pass a partial map of locale to ID to trusted plain text. You may define a locale with no bundled file. Each message resolves independently. Use UTF-8 and keep the exact age placeholder, including spaces, once. Avoid markup, control characters and unrelated interpolation tokens. Malformed locales, duplicate normalized locale keys, invalid templates, unknown override IDs and invalid parameter lists raise `InvalidArgumentException`.

```php
use Stdnum\Localization\ValidationMessages;

$app = [
    'fr_CA' => ['invalid_format' => 'Vérifiez le format.'],
    'xx' => ['invalid_format' => 'Check the format.'],
    'en' => ['invalid_date' => 'Check the date.'],
];
$fr = new ValidationMessages('fr-CA', $app);
echo $fr->message('invalid_format');   // Vérifiez le format.
echo $fr->message('invalid_checksum'); // La somme de contrôle de l’identifiant est incorrecte.

$custom = new ValidationMessages('xx-YY', $app);
echo $custom->message('invalid_format'); // Check the format.
echo $custom->message('invalid_date');   // Check the date.
echo $custom->message('invalid_length'); // The identifier has an invalid length.
```

## Locale lookup order

Supply a two- or three-letter language, optionally a four-letter script and a two-letter or three-digit region. Both `-` and `_` work. Case is normalized. For each candidate in order, try the application's exact message ID, then its shared `invalid_component` override for a specific CNP component, then the bundled message. Only a miss advances to the next candidate. English is the last fallback.

An explicit script takes priority. The resolver can drop it for compatible regional or language defaults. A region can select a different script, as in `sr_ME`. Unknown explicit scripts stay intact. For `iw`, `in` and `tl`, the requested spelling precedes its alias (`he`, `id` and `fil` respectively) at each compatible level. Chinese uses a dedicated mapping. Hans or CN/SG select `zh_CN`, Hant or TW/HK/MO select `zh_TW`, with the explicit script taking priority. Bare `zh` reaches English unless overridden.

| Request | Candidates in order |
| --- | --- |
| `fr-Latn-CA` | `fr_Latn_CA`, `fr_Latn`, `fr_CA`, `fr`, `en` |
| `sr-ME` | `sr_ME`, `sr_Latn`, `en` |
| `sr-Latn-ME` | `sr_Latn_ME`, `sr_Latn`, `sr_ME`, `en` |
| `sr-Cyrl-ME` | `sr_Cyrl_ME`, `sr_Cyrl`, `sr`, `en` |
| `zh-HK` | `zh_HK`, `zh_TW`, `en` |
| `zh-Hant-HK` | `zh_Hant_HK`, `zh_Hant`, `zh_TW`, `en` |
| `no_NO` | `no_NO`, `no`, `en` |

Use `nb` for Norwegian Bokmål and `nn` for Norwegian Nynorsk. With bundled messages alone, both `no` and `no_NO` reach English.

A regional override can work for a regional request and still lose to an earlier bundled script or be skipped for a script-specific request. Put shared script wording under the script ID, or use the exact locale for a narrower change.

```php
use Stdnum\Localization\ValidationMessages;

$app = [
    'sr_ME' => ['invalid_format' => 'Regionalna poruka.'],
    'zh_HK' => ['invalid_format' => '地區訊息。'],
];
$format = static fn (string $locale, array $map = []) =>
    (new ValidationMessages($locale, $map))->message('invalid_format');

assert($format('sr-ME', $app) === 'Regionalna poruka.');
assert($format('sr-Latn-ME', $app) === $format('sr_Latn'));
assert($format('zh-HK', $app) === '地區訊息。');
assert($format('zh-Hant-HK', $app) === $format('zh_TW'));

$app['sr_Latn'] = ['invalid_format' => 'Proverite format.'];
$app['zh_Hant_HK'] = ['invalid_format' => '請檢查格式。'];
assert($format('sr-Latn-ME', $app) === 'Proverite format.');
assert($format('zh-Hant-HK', $app) === '請檢查格式。');
```

## Display and privacy

Escape the plain text for its destination. For Arabic, Dhivehi, Hebrew, Pashto, Persian and Urdu, set the message container to `dir="rtl"` when displaying that language. Use the actual display language after fallback. Check punctuation around Latin abbreviations, package names and ASCII age digits. If your application renders a field label separately, isolate it with `<bdi dir="auto">` or equivalent styling. Keep markup and bidi controls out of catalogues. Never treat an interpolated message as trusted HTML.

Localization leaves validation, normalization, generation, exception contracts, FakerPHP, Doctrine and VIES behavior unchanged. A local check cannot establish issuance or ownership. Keep input, exception objects and decoded details out of public error responses.
