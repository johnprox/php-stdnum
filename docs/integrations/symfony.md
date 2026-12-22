# Symfony

Use a standalone Validator constraint to check a field, or register the bundle in a Symfony application to enable validation, editable Form fields and scalar serialization. The release tests cover Symfony 6.4, 7.4, 8.1 and 8.2. The commands below use the 7.4 line throughout. Keep your application’s components on a compatible line. [Compatibility and tested versions](../guide/compatibility.md#application-profiles)

[Validation](#validate-a-field) · [Bundle configuration](#bundle-registration) · [Forms](#editable-identifier-fields) · [Serializer](#serializer) · [Messages](#messages-and-privacy) · [Personal requirements](#compare-encoded-fields) · [Related DTO fields](#compare-related-dto-fields) · [Cache management](#cached-constraints)

## Validate a field

Install the packages for standalone validation. A translator, container, Form and Serializer are optional. Save each standalone example in a separate PHP file beside `composer.json` and run it with the PHP CLI. The examples below use synthetic values.

```sh
composer require "php-stdnum/php-stdnum:^0.5.0" 'symfony/validator:7.4.*'
```

```php
<?php
require __DIR__.'/vendor/autoload.php';

use Stdnum\Symfony\Validator\Identifier;
use Symfony\Component\Validator\Validation;

$validator = Validation::createValidator();
$violations = $validator->validate('11111110', new Identifier(type: 'ro.vat'));
echo count($violations), PHP_EOL; // 0

$invalid = $validator->validate('11111111', new Identifier(type: 'ro.vat'));
echo $invalid[0]->getCode(), PHP_EOL; // invalid_checksum
```

In a test, check both the violation count and the code. The second value changes only the check digit. The code stays the same when the [message language](#messages-and-privacy) changes. Successful validation leaves the input unchanged. Choose other selectors in the [catalogue](https://php-stdnum.org/identifiers.html) and check their [components](../guide/components.md).

For attributes, use `Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator()` and declare the constraint on your model. This class fragment uses a required CNP and an optional Finnish identifier.

```php
use Stdnum\Symfony\Validator\Identifier;
use Symfony\Component\Validator\Constraints\NotBlank;

final class Customer
{
    #[NotBlank]
    #[Identifier(type: 'ro.cnp', groups: ['Default'], payload: ['field' => 'customer'])]
    public mixed $personalNumber;

    #[Identifier(type: 'fi.hetu', options: ['allowArtificial' => true])]
    public mixed $finnishNumber;
}
```

`Identifier` accepts `type`, named native `options`, optional `now`, `message`, `groups`, `payload` and `requirements`. The generic constraint validates its configuration eagerly. It supplies no parameters for custom messages, so `{{ reason }}` and `{{ type }}` remain literal. Null and the empty string are skipped. Add `NotNull` or `NotBlank` for presence. Strings and exact matching registered objects are reparsed under the configured policy. Other PHP types fail without coercion.

Standard YAML and XML Validator mappings support both `Identifier` and `Stdnum\RO\Cnp\Symfony\CnpConstraint`. For example, in `config/validator/validation.yaml`:

```yaml
App\Dto\Customer:
    properties:
        vat:
            - Stdnum\Symfony\Validator\Identifier: { type: ro.vat }
        personalNumber:
            - Stdnum\RO\Cnp\Symfony\CnpConstraint: { minAge: 18 }
```

Use PHP mapping or attributes for a reference time or another object option. In YAML, select a `Gender` with `!php/enum Stdnum\RO\Cnp\Enum\Gender::Female`. Native parser options must have their declared PHP types. XML mapping values are strings, so XML cannot supply a boolean, enum or object option. Passing XML text to a typed enum or object parameter such as `gender` or `now` produces a PHP type error naming the parameter and its required type.

## Bundle registration

In a FrameworkBundle application, install the matching components. For the 7.4 line:

```bash
composer require 'symfony/framework-bundle:7.4.*' 'symfony/validator:7.4.*'
```

Add the `StdnumBundle` entry in `config/bundles.php`. Keep FrameworkBundle and all other application entries. The library has no Flex recipe.

```php
<?php
return [
    Symfony\Bundle\FrameworkBundle\FrameworkBundle::class => ['all' => true],
    // Keep the application’s other bundles here.
    Stdnum\Symfony\StdnumBundle::class => ['all' => true],
];
```

An application using only validation can configure the following.

```yaml
# config/packages/framework.yaml
framework:
    validation: { enabled: true }

# config/packages/stdnum.yaml
stdnum:
    validation: true
    forms: false
    serializer: { enabled: false }
    doctrine: { enabled: false }
```

```bash
php bin/console cache:clear
php bin/console cache:warmup
```

| Setting under `stdnum` | Default | Effect |
| --- | --- | --- |
| `validation` | `true` | Registers the generic and CNP constraint validators. Set false for a host without Validator. |
| `forms` | `auto` | Registers a tagged form type when Form is installed. Use `true` to require Form. With `false` the bundle skips service registration. Symfony can still instantiate the field by class name. |
| `serializer.enabled` | `false` | Registers the normalizer when explicitly enabled. Default representation is canonical. |
| `doctrine.enabled` | `false` | Registers generated DBAL mappings through DoctrineBundle. [Doctrine setup](doctrine.md) |

These features can be enabled independently. An explicitly enabled feature with a missing component fails during setup. Configure the corresponding host feature under `framework` too. The dedicated `Stdnum\RO\Cnp\Symfony\StdnumRoCnpBundle` supports CNP-specific constraints and requires Validator. It can coexist with the generic bundle.

Use literal values for the package feature switches and default representation. These are resolved during container compilation. Choose different literals in environment-specific package files or Symfony’s `when@prod` configuration.

For a manual uninstall, first remove the `stdnum` configuration, registered bundles and application service references, mappings or form types that depend on the package. Then run `composer remove php-stdnum/php-stdnum` so cache-rebuild scripts can boot the remaining application.

## Editable identifier fields

Install the matching `symfony/form` package and enable forms in the host and package configuration.

```bash
composer require 'symfony/form:7.4.*'
```

```yaml
framework:
    form: { enabled: true }
stdnum:
    forms: true
```

In a form type’s `buildForm()` method, add the field to the supplied `$builder`. Put the imports at file scope.

```php
use Stdnum\Symfony\Form\Type\IdentifierType;
use Symfony\Component\Validator\Constraints\NotBlank;

$builder->add('vat', IdentifierType::class, [
    'identifier_type' => 'ro.vat',
    'constraints' => [new NotBlank()],
]);
```

The model holds null or the exact selected class. Null renders as empty text. A valid submission becomes the selected object. Empty optional input becomes null. Set a server-side constraint for required fields. The field uses the native spelling rules with `trim: false`. Symfony text fields convert scalar submissions to strings before transformation. The direct transformer `Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer` accepts strings or null. Invalid text leaves the field unsynchronized and visible for correction.

| Field option | Meaning |
| --- | --- |
| `identifier_type` | Required registered selector |
| `identifier_options` | Named native parser options such as `allowArtificial` for Finnish HETU |
| `identifier_now` | Fixed `DateTimeImmutable` reference instant |
| `identifier_format` | Exact native `Raw` or `Separated` enum case when supported. By default the field renders `compact()`. |

All registered identifiers support editable fields. Render the canonical or an editable native representation. An application can set the standard field-level `invalid_message` and `invalid_message_parameters` and supply translations in the validators domain. Symfony retains submitted view data for correction. Its Form error metadata can include the submitted value in the violation’s invalid value and `{{ value }}` parameter, even when the displayed message omits it. Choose what to record or expose from form errors. In Twig, `{{ form_errors(form.vat) }}` displays field errors. The block prefix for form themes is `stdnum_identifier`.

In a standalone host, Symfony's Validator extension supplies form errors and constraint groups. Run this with Form and Validator installed.

```php
<?php
require __DIR__.'/vendor/autoload.php';

use Stdnum\Symfony\Form\Type\IdentifierType;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Forms;
use Symfony\Component\Validator\Validation;

$factory = Forms::createFormFactoryBuilder()
    ->addExtension(new ValidatorExtension(Validation::createValidator()))
    ->getFormFactory();
$form = $factory->create(IdentifierType::class, options: [
    'identifier_type' => 'eu.vat',
    'required' => false,
]);
$form->submit('DE 135.792.460');
var_dump($form->isValid()); // bool(true)
echo $form->getData()->compact(), PHP_EOL; // DE135792460
```

## Serializer

Install the matching Serializer and property helpers for nested DTOs, then enable the host serializer and the identifier normalizer.

```bash
composer require 'symfony/serializer:7.4.*' 'symfony/property-access:7.4.*' 'symfony/property-info:7.4.*'
```

```yaml
framework:
    serializer: { enabled: true }
stdnum:
    serializer:
        enabled: true
        representation: canonical
```

The next fragment uses the configured `$serializer` service. Canonical text is the default output. Deserialize it with the same class for a round trip, or request masking explicitly for display.

```php
use Stdnum\RO\Vat;

$vat = Vat::parse('11111110');
$json = $serializer->serialize($vat, 'json');
$same = $serializer->deserialize($json, Vat::class, 'json');
$masked = $serializer->serialize($vat, 'json', [
    'stdnum_representation' => 'masked',
]);
```

The normalizer uses priority 1000 ahead of ObjectNormalizer and JsonSerializableNormalizer. Higher-priority application normalizers can take precedence. Standalone consumers can register `Stdnum\Symfony\Serializer\IdentifierNormalizer` before their general normalizers. Its constructor accepts an optional presenter, translator and `defaultRepresentation` of `masked` or `canonical`.

The [component methods](../guide/components.md), such as `encodedBirthDate()` and `addressCode()`, require explicit calls. Ordinary `ObjectNormalizer` discovery skips them. It can still expose existing public properties and getters such as PESEL’s `getBirthDate()`. Handling of nested dates and enums depends on the installed normalizers and context. Compare the output shape as well as the keys before upgrading a custom stack.

For standalone DTO serialization, put the identifier normalizer first. This fragment assumes a parsed `$identifier` and opts into masking. Keep API responses on an explicit allowlist even when using a serializer.

```php
use Stdnum\Symfony\Serializer\IdentifierNormalizer;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

$serializer = new Serializer([new IdentifierNormalizer(), new ObjectNormalizer()], [new JsonEncoder()]);
$json = $serializer->serialize($identifier, 'json', [IdentifierNormalizer::REPRESENTATION => 'masked']);
```

Only exact registered classes use this scalar representation. Other objects proceed to the application's other normalizers. Denormalization requires an explicit registered FQCN and reparses strings or matching objects under native policy. Masked output cannot round-trip. Null is preserved in nullable DTO properties. Direct deserialization to a nonnullable identifier rejects null.

`stdnum_representation` requests a supported representation. `stdnum_options` supplies native named options, including `now` when supported. `stdnum_type` can confirm the target. Unknown `stdnum_` context keys and unsupported targets or formats raise `SerializationConfigurationException`. Invalid data raises `IdentifierSerializationException`, a `NotNormalizableValueException` carrying the identifier selector and a safe reason. During deserialization the exception also exposes Symfony’s property path and expected input types, including for nested DTO fields. Use the presenter or an application DTO for explicit metadata. [Disclosure and presentation](../guide/serialization.md)

## Messages and privacy

### Translation discovery and application overrides

With Symfony Translation installed and enabled, FrameworkBundle discovers [76 bundled catalogues](../development/translations.md#bundled-locales) under `src/Symfony/translations`. Use the `validators` domain. Configure the application's locale and translator fallbacks in Symfony. Host locale parents and fallbacks apply to each key. The [standalone PHP resolver](../guide/localization.md#locale-lookup-order) plays no part here.

Register `Stdnum\Symfony\StdnumBundle` as [shown above](#bundle-registration) for generic integration. For dedicated CNP validation alone, register `Stdnum\RO\Cnp\Symfony\StdnumRoCnpBundle::class => ['all' => true]` instead. With both bundles, the generic bundle owns discovery. With only the dedicated bundle, it points its own conventional `kernel.bundles_metadata` path at `src/Symfony` when FrameworkBundle supplies matching metadata. This preserves its position in native discovery order. Later bundles, configured translation paths and the application translation directory retain their native precedence. Future conventional resource directories under that shared path can also be discovered for the dedicated bundle. Neither bundle forces Translation on.

Use `translations/validators.ro.yaml` to override entries in a Romanian application. The two keys below address different validation paths.

```yaml
stdnum.types.ro.cnp.invalid_checksum: 'Verificați cifra de control.'
'The value is not a valid CNP: {{ reason }}.': 'Verificați CNP-ul.'
```

- **Generic validator with an injected translator.** For package defaults, try `stdnum.types.ro.cnp.invalid_checksum`, `stdnum.invalid_checksum`, then `stdnum.invalid_identifier`. The resolved text is used once. If lookup fails, the validator uses its legacy English message. A custom constraint `message` uses Symfony's own translation path.
- **Builder only.** A translator on the Validator builder translates the original English phrase keys, such as `The identifier has an invalid checksum.`. For named type-specific lookups, inject the translator into `IdentifierValidator` through the constraint-validator factory.
- **Form.** The default transformation failure uses `The value is not a valid identifier.` as a key. The bundled translation expresses a neutral refusal. Supply `invalid_message` and `invalid_message_parameters` for application text.
- **Serializer.** The normalizer uses the named key order above, omitting the type key if the type is unknown. Without a translator or matching entry it reads the generated English XLIFF directly.
- **Dedicated CNP.** The four existing English constraint messages remain literal keys. Match punctuation and placeholders exactly. Without a usable catalogue the legacy Form, builder and CNP paths can show English, including an invalidity statement or an interpolated reason even when inspection was refused.

### Standalone Validator with Translation

Install the components for XLIFF loading alongside Validator.

```sh
composer require 'symfony/translation:7.4.*' 'symfony/config:7.4.*'
```

From the project root, register the package file first, then any application resources for the same locale and domain. Set the builder's domain to `validators` so the dedicated CNP messages use it too.

```php
<?php
require __DIR__.'/vendor/autoload.php';

use Stdnum\RO\Cnp\Symfony\CnpConstraint;
use Symfony\Component\Translation\Loader\XliffFileLoader;
use Symfony\Component\Translation\Translator;
use Symfony\Component\Validator\Validation;

$translator = new Translator('ro');
$translator->addLoader('xlf', new XliffFileLoader());
$translator->addResource(
    'xlf',
    'vendor/php-stdnum/php-stdnum/src/Symfony/translations/validators.ro.xlf',
    'ro',
    'validators',
);
$validator = Validation::createValidatorBuilder()
    ->setTranslator($translator)
    ->setTranslationDomain('validators')
    ->getValidator();
$errors = $validator->validate('synthetic-canary', new CnpConstraint());
echo $errors[0]->getMessage(), PHP_EOL;
// CNP-ul nu a putut fi validat.
```

### CNP parameters and privacy

Violation codes preserve native reasons, including `input_too_large` and `unsupported_identifier_class`. The generic constraint reports `invalid_type` for an unsupported PHP type and `wrong_identifier_type` for a different registered object. The dedicated `CnpConstraint` accepts strings and skips null and the empty string. Other PHP types receive `invalid_type` with Symfony's own type message.

Apply `CnpConstraint` as an attribute to properties or parameters. It accepts inclusive `minAge` and `maxAge`, a `Stdnum\RO\Cnp\Enum\Gender` case as `gender`, a `DateTimeImmutable` reference as `now`, plus `groups` and `payload`. Only the first failing check below emits a violation.

| Check | Code | Public message property |
| --- | --- | --- |
| Parse the string | Native reason token | `message` |
| Match the requested gender | `invalid_gender_match` | `genderMessage` |
| Reach the minimum age | `min_age` | `minAgeMessage` |
| Stay within the maximum age | `max_age` | `maxAgeMessage` |

The bundled CNP translations omit the reason token and the expected gender from display, including in English. Application translations can still use `{{ reason }}` for `message` on parse failure and `{{ expected_gender }}` for `genderMessage` on mismatch. The latter is the lowercase configured value (`male` or `female`). The age messages receive `{{ min_age }}` or `{{ max_age }}` for inclusive bounds. Translate the original keys or set the corresponding public message properties on a constraint instance.

Both constraints set the violation's invalid value to null and omit submitted identifiers from their parameters. Symfony retains the validation root, and Form errors can retain submitted view data. Applications control custom messages, invalid form text, profiler roots, request logging and third-party traces. Configuration and missing-resource failures remain installation errors. [Right-to-left display and escaping](../guide/localization.md#display-and-privacy)

## Compare encoded fields

The generic constraint accepts [personal requirements](../guide/personal-requirements.md) in a standalone validator, a form's `constraints` option or an application using the bundle.

```php
<?php
require __DIR__.'/vendor/autoload.php';

use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Symfony\Validator\Identifier;
use Symfony\Component\Validator\Validation;

$day = new DateTimeImmutable('2026-03-01 UTC');
$rule = new Identifier(
    type: 'fi.hetu',
    now: $day,
    options: ['allowArtificial' => true],
    groups: ['review'],
    requirements: new PersonalRequirements($day, minAge: 18, sex: EncodedSex::Female),
);
$submittedCode = '131052-900W'; // Synthetic artificial HETU.
$violations = Validation::createValidator()->validate($submittedCode, $rule, ['review']);
echo $violations[0]->getCode(), PHP_EOL; // requirement_unavailable
```

Request the `review` group to apply this rule. The artificial number passes the opted-in Finnish parser but supplies neither a complete birth date nor a sex reading. Omitting `allowArtificial` produces a structural failure first. [Finnish HETU](../reference/fi.md#fi-hetu-provenance)

The comparison day controls civil age. Parsing and revalidating an object use the native validation clock. For deterministic parsing, supply `now` once, either as an adapter argument or as a supported native option. The two dates can differ.
A native failure keeps its existing code. A known mismatch uses `requirement_mismatch`. Insufficient information, including an artificial HETU in this example, gives `requirement_unavailable`.
Both yield a violation with a suppressed invalid value. Null and the empty string still skip validation. Use `NotBlank` for presence.
Override `stdnum.types.fi.hetu.requirement_unavailable` in the bundle's validators domain or supply `message:`.
When only the Validator builder has a translator, use the exact English phrases as override keys, including punctuation. The keys are `The identifier does not meet the requirement.` and `The identifier does not provide enough information to determine whether the requirement is met.` Avoid putting expected personal data into cached attribute metadata or messages.
The CNP constraint, form transformer and serializer retain their existing conversion and validation behavior.

For a policy failure, an injected translator checks the type-specific key and then the generic policy key. If both are missing it uses the English policy phrase. The fallback `stdnum.invalid_identifier` is reserved for ordinary failures.

## Compare related DTO fields

In a class-level validation callback, wait for both fields to contain typed values before [checking consistency](../guide/relationships.md#compare-imported-fields). Attach a violation to the conflicting property only when the comparison is conclusive. For a deserialized `ca.gst_hst` account, `$account->toBusinessNumber()` returns a separate value. The account still serializes with its full program reference unless you explicitly request masking.

## Cached constraints

Deploy or roll back the application mappings and library together. Treat validator metadata as sensitive. It can include an expected birth date, sex and a fixed reference day. On every upgrade, rollback or mapping change, isolate caches per release or clear and rebuild them using the **destination** code and configuration. Include compiled PHP exports and serialized pools. Restart long-running workers and verify that a known mismatch fails under the destination policy before serving requests.

On Symfony 6.4 and 7.4, loading an `Identifier` constraint compiled with php-stdnum v0.4.0 or v0.5.0 can call `__wakeup()` after a rollback to php-stdnum v0.3.0. That release lacks the method. Even a compiled constraint without personal requirements can fail. With ordinary PHP serialization, the v0.3.0 validator rejects the option marker on a serialized policy, but a plain constraint can still load.

A cache hit can also bypass a new requirement silently. If the cached mapping predates the policy, Symfony can reuse the plain constraint without loading the new mapping. This can happen even between deployments using the same library version. The option marker cannot protect a policy absent from the cached metadata.

The same stale mapping can hide changes to built-in Symfony constraints. Running `cache:warmup` alone does not refresh existing metadata. A shared system pool outside the kernel cache directory can survive `cache:clear`. Use a separate namespace for each release, or drain workers and clear the affected pool before rebuilding it. For the standard validator pool, run `php bin/console cache:pool:clear cache.validator` in the destination environment. Check the configured pool name and backend for custom setups. During a rolling deployment, keep old workers from repopulating a pool used by new ones.

A relative date such as `new DateTimeImmutable('today')` in an attribute is evaluated when the metadata is created. It can stay fixed across requests. An attribute or PHP metadata mapping with a fixed date keeps that same civil day across metadata caching, serialization and reuse. Use that approach for a historical cutoff. For a moving reference, inject your application's clock and build the constraint inside the request or job, even when reusing the Validator service. YAML and XML mappings remain suitable for scalar settings. This application fragment uses a clock returning `DateTimeImmutable`, a Validator and a submitted PESEL.

```php
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Symfony\Validator\Identifier;

$policy = new PersonalRequirements($clock->now(), minAge: 18);
$violations = $validator->validate($submittedCode, new Identifier('pl.pesel', requirements: $policy));
```
