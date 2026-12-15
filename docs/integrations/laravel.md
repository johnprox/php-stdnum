# Laravel

Install the package in a Laravel 12 or 13 application. Laravel discovers both the generic identifier service provider and the dedicated Romanian CNP provider. Component-only applications need Illuminate Validation for rules, Database for Eloquent casts and HTTP for resources. [Compatibility and tested versions](../guide/compatibility.md)

```sh
composer require php-stdnum/php-stdnum
```

[Form Requests](#form-requests-and-rules) · [Messages](#messages-and-reasons) · [Providers](#manual-registration-and-existing-cnp-applications) · [Eloquent](#eloquent-identifier-attributes) · [HTTP resources](#http-resources) · [Factories](#fakerphp-in-eloquent-factories)

## Form Requests and rules

Add a rule to the normal application Form Request. Use a selector for simple validation, or the object rule for a type with native options.

```php
use Illuminate\Foundation\Http\FormRequest;
use Stdnum\Laravel\Rules\IdentifierRule;

final class CustomerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'vat' => ['required', 'stdnum:ro.vat'],
            'personal_number' => ['nullable', IdentifierRule::for('ro.cnp')],
            'european_vat' => ['sometimes', 'stdnum:eu.vat'],
            'finnish_number' => ['nullable', IdentifierRule::for(
                'fi.hetu', options: ['allowArtificial' => true],
            )],
        ];
    }
}
```

`stdnum:<selector>` takes one selector. Supply a trusted registry ID or exact registered class. IDs are ASCII, case-insensitive and bounded to 256 bytes. An FQCN accepts one optional leading namespace separator. The object rule accepts named native parser options and an optional `now` reference instant. Supply `now` only once. Unknown or mistyped options, positional arguments, callbacks and overriding `value` are configuration errors. [Selectors](../../IDENTIFIERS.md)

Laravel's `required`, `nullable` and `sometimes` rules determine presence. The package rule is non-implicit. It accepts strings or objects of the exact selected class, reparsing objects with the configured clock and options. Other inputs fail without coercion. Laravel's `string` rule excludes value objects. Validation leaves the submitted value unchanged.

## Messages and reasons

`IdentifierRule::for('ro.cnp')->failureCode($value)` yields null, the native reason token, `invalid_type` or `wrong_identifier_type`. Codes, including `input_too_large` and `unsupported_identifier_class`, are independent of locale. Package defaults omit submitted values and decoded data. Older Laravel versions can expand a wildcard key into an input placeholder over several replacement passes. When a colon-bearing field's display name contains `:input` in any case, `:ATTRIBUTE` or `:Attribute`, the package uses its translated neutral label. Other colons are allowed. Use trusted wildcard labels and keep the framework patched.

The English and Romanian catalogues use the `stdnum` namespace. For a type-specific override, put `stdnum::validation.types.ro.cnp.invalid_checksum` in the application's vendor catalogue. Reason fallback uses `stdnum::validation.invalid_checksum`, then `stdnum::validation.invalid_identifier`. Overrides belong in `lang/vendor/stdnum/<locale>/validation.php`. The loader accepts a fully nested array or a single fully dotted key. With a nested array, give `ro` and `cnp` separate keys.

```php
return [
    'types' => ['ro' => ['cnp' => ['invalid_checksum' => 'Check the control digit.']]],
];
```

The equivalent flat entry is `'types.ro.cnp.invalid_checksum' => 'Check the control digit.'`.

Laravel's inline, attribute and rule message overrides keep their usual precedence. Use the `IdentifierRule` class key for the object-rule message. Object rules and Resources use the container translator when available. String rules use the validator's translator. Each uses the same translation context for package text and the neutral label, with bundled English as a last resort. Laravel can expand application-defined `:input` placeholders and retains request data. Review custom text and logging separately. Avoid serializing validators or whole error bags.

## Manual registration and existing CNP applications

To select providers yourself, disable package discovery in the application's Composer manifest.

```json
{"extra":{"laravel":{"dont-discover":["php-stdnum/php-stdnum"]}}}
```

This disables both providers. In `bootstrap/providers.php`, register the providers your application uses. Then run `php artisan package:discover` and start a fresh process.

```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    Stdnum\Laravel\StdnumServiceProvider::class,
    Stdnum\RO\Cnp\Laravel\CnpServiceProvider::class,
];
```

The generic provider adds `stdnum:<type>` and translations. The dedicated provider supplies `CnpRule`, `cnp` and CNP-specific options `adult`, `minor`, `female` and `male`. The string rule also accepts `no-nif` and `allow-nif` for compatibility. Both have no effect. Use `stdnum:ro.cnp` for a CNP and `stdnum:ro.nif` for a Romanian tax identification number for a person without a CNP. Register either or both. Applications using Laravel 11.0.0, 11.34.2 or 12.0.0 with Symfony Console 7.4.23 can fail during the framework's own discovery step.

For custom age limits, gender or a reference time, use the dedicated object rule. Its optional constructor arguments are `minAge`, `maxAge`, `gender` (a `Stdnum\RO\Cnp\Enum\Gender` case) and `now` (a `DateTimeImmutable`).

```php
use Stdnum\RO\Cnp\Laravel\CnpRule;

$rules = ['number' => ['required', new CnpRule(minAge: 21, now: $referenceTime)]];
```

Both CNP rules have English and Romanian defaults. Override the object rule with a class key such as `'number.'.CnpRule::class => '…'`. The string rule supports an inline `number.cnp` message, `validation.custom.number.cnp` or `validation.cnp`. Its optional `:requirement` expands to a localized description of the current tags. The package expands this token in its own summary template before Laravel inserts the field name. Laravel supplies application messages to the replacer after native interpolation, so use a trusted label there too.

## Eloquent identifier attributes

Map a character column to the selected type with `IdentifierCast`. For example, a payment or invoicing model can retain the country prefix where its identifier contract includes it.

```php
use Illuminate\Database\Eloquent\Model;
use Stdnum\Laravel\Casts\IdentifierCast;

final class Customer extends Model
{
    protected $fillable = ['personal_number', 'vat', 'european_vat'];
    protected $hidden = ['personal_number'];

    protected function casts(): array
    {
        return [
            'personal_number' => IdentifierCast::class . ':ro.cnp',
            'vat' => IdentifierCast::class . ':ro.vat',
            'european_vat' => IdentifierCast::class . ':eu.vat',
        ];
    }
}

// In a migration:
$table->string('personal_number', 128)->nullable();

$customer->vat = 'RO 111 111 10';
$customer->save();                     // Stores the string "11111110".
$customer->refresh()->vat;             // Stdnum\RO\Vat.
$customer->european_vat = 'DE135792460'; // EU VAT keeps its national prefix.
```

Writing a valid string or exact matching object stores `compact()` with leading zeros intact. Reading it restores that class. Null stays null in both directions. The database enforces required columns. Empty strings, invalid data and other PHP types fail. Errors carry `type`, `reason` and `direction` (`read`, `write` or `serialize`) on `IdentifierCastException`. Invalid stored text raises an error on read.

Reading existing formatted text leaves the column unchanged. Explicit reassignment writes canonical text. Reassigning an equivalent value to canonical storage stays clean. Converting a legacy spelling to canonical text may mark the attribute dirty. Bulk writes and raw queries can bypass casts and model events. Validate and canonicalize those values at the write boundary. An application migration must handle legacy integer columns, where leading zeros may already be lost.

Casts read, write and serialize canonical text for every registered type, including payment card and passport numbers. Applications choose whether to persist a value and supply any required encryption or tokenization. Control exposure through model `hidden`/`visible`, response fields, mass assignment and application logging. A masked resource cannot redact a raw model included alongside it.

## HTTP resources

Use these alternatives in an endpoint that already holds an identifier. A single item or collection defaults to canonical text. Select masking explicitly for display.

```php
use Stdnum\Laravel\Resources\IdentifierResource;

return IdentifierResource::masked($vat);
// {"data":{"type":"ro.vat","value":"...native masked text..."}}

return IdentifierResource::canonical($vat, metadata: ['iso', 'name']);
// data.value is canonical; data.metadata contains only iso and name.

return IdentifierResource::collection($identifiers);
// Each member uses canonical text, including keyed collections.
```

Each envelope contains `type`, `value` and optional requested `metadata`. Root resources use Laravel's `data` wrapper. Nested resources keep the envelope. `wrap()` and `withoutWrapping()` apply independently of the application's base resource. Collections preserve keys where supported and retain pagination metadata. Pass a representation as the second argument for every member, for example `IdentifierResource::collection($identifiers, 'masked')`.

`masked(null)` and `canonical(null)` return null for nullable fields. For a literal JSON null at the root, use `response('null', 200, ['Content-Type' => 'application/json'])`. Choose `native($identifier, $format)` for an explicit native format or `fromString($type, $value, …)` to parse a typed string first. Invalid data raises `IdentifierResourceException` with a safe reason and type. Invalid setup raises `IdentifierResourceConfigurationException`. EN/RO messages follow type, reason and safe English fallback. The resource retains presented text only. For a scalar inside an existing resource, use the presenter. [Representations, metadata and disclosure](../guide/serialization.md)

## FakerPHP in Eloquent factories

Register the provider during setup on the generator that factories actually use. [FakerPHP installation and options](fakerphp.md)

```php
use Faker\Generator;
use Stdnum\FakerPHP\IdentifierProvider;

app(Generator::class)->addProvider(new IdentifierProvider());
```

Return the native object for an attribute configured with the corresponding cast.

```php
return ['ship_number' => $this->faker->stdnumIdentifier('global.imo')];
```

Factories use the container's `Faker\Generator` binding. The helpers `fake()` and `fake($locale)` resolve generators keyed by locale. Register the provider on each helper instance you use.

```php
use Stdnum\FakerPHP\IdentifierProvider;

fake()->addProvider(new IdentifierProvider());
fake('ro_RO')->addProvider(new IdentifierProvider());
$ship = fake('ro_RO')->stdnumIdentifier('global.imo');
```
