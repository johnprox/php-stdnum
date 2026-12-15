# Validation translations

The package ships English (`en`) and Romanian (`ro`). A validation message describes a local check. It cannot confirm issuance, authenticity or identity. Core validation, diagnostic exceptions, Faker locales and registry metadata stay independent of the display language.

## Editing or adding a locale

1. Read [English](../../translations/en.json) for each complete sentence and [Romanian](../../translations/ro.json) for a second rendering. The context table below uses the same slot names. For a correction edit only that locale's JSON. For an approved addition create `translations/<locale>.json` with `locale` and a complete `messages` object, then add its ID once to `LOCALES` in the [development schema](../../translations/schema.py). Use lowercase language, title-case script and uppercase region separated by underscores. XLIFF metadata uses hyphens.
2. Use UTF-8 NFC plain text, one nonempty string per slot. Preserve the exact case of CNP and configuration tokens. Keep each specified parameter exactly once, in natural order. Never insert markup, bidi controls, raw input, a reason code, an exception, identity data or decoded attributes. Escape output in the application. Review mixed-direction output with Latin labels, punctuation and numerals in the actual renderer.
3. Run `composer generate-translations`, then `composer check-translations` and `python3 tests/Integration/test_translations.py`. The generator uses Python 3 and the PHP CLI. Commit the source, generated PHP array and XLIFF, generated locale index and any distinct regression cases together. Check the diff. Never hand-edit generated files. The check compares two builds in memory and verifies the committed bytes without writing to the checkout.
4. Run `vendor/bin/pest --parallel --processes=28` and the [applicable installed hosts and quality checks](testing.md). The native catalogue test covers every shipped locale. Exercise new script and regional distinctions explicitly. Correct a key's meaning in English first and revisit every affected locale before shipping.
5. Record drafting method, technical checks, semantic review, independent fluent review and any attested native review separately. Review complete rendered sentences with field names, fallback labels and ages 0, 1, 2, 17, 18 and custom bounds. Resolve missing or materially uncertain translations before including a locale. A passing checker establishes structure only.

## Punctuation and visible text

An attached colon can mark an inflection, as in `CNP:n` or `CNP:tä`. Keep placeholder names exact. The checks recognize colon tokens at word boundaries and reserve names such as `:attribute`, `:input`, `:requirement` and compound parameter names even within words. Plain PHP overrides support only the two age parameters described below. Keep the spaces inside their double braces.

Give every message visible content. Separators, combining marks, join controls, Hangul fillers and Braille blank alone do not suffice. Keep combining marks and the zero-width joiner or non-joiner where the writing system needs them. Join controls cannot conceal a placeholder. Source catalogues require NFC. The plain PHP presenter checks UTF-8 without normalizing the supplied text.

## Message context

| Source slots | Meaning and audience | Required parameters |
|---|---|---|
| `invalid_identifier` | Unspecified failure, including a Form transformation refusal. Give no validity verdict. | None |
| `invalid_format`, `invalid_length` | Malformed shape or alphabet versus incorrect length after applicable normalization. Some schemes use format for both. | None |
| `invalid_checksum` | Failed control, possibly letters or several characters. Romanian uses “sumă de control”. | None |
| `invalid_date`, `invalid_component` | Date outside the accepted calendar or policy versus a field, range or combination. Keep component details private. | None |
| `unsupported_identifier_class`, `input_too_large` | Unsupported here versus input too long to inspect. Neither determines validity. | None |
| `invalid_type`, `wrong_identifier_type` | Wrong kind of input versus an identifier object for a different type. Symfony's generic validator accepts a string or matching object. | None |
| `field.` plus each of the ten preceding IDs | Laravel field variants. Keep input-type wording applicable to both the generic rule and string-only Resource factory. | `:attribute` |
| `field.identifier_object_required`, `resource_label` | Laravel object-only Resource constructor and a standalone display name for Resource errors and unsafe wildcard labels. | `:attribute` for the first, none for the label |
| `unsupported_representation`, `invalid_target`, `invalid_context`, `presentation_failed` | Presentation and configuration errors. Distinguish an unavailable rendering, a conflicting or unregistered target class, invalid options and a failed presentation. | None |
| `serializer_unavailable` | Integration setup advice. Preserve `symfony/serializer` and `stdnum.serializer.enabled`. | None |
| `cnp_string`, `cnp_invalid`, `cnp_male`, `cnp_female` | Laravel CNP rule. Require a string, report a malformed number or describe the configured sex requirement. State only what is required. | `:attribute` |
| `cnp_min_age`, `cnp_max_age` | Laravel object rule. Inclusive policy thresholds on age calculated from the CNP. | `:attribute` and respectively `:min_age` or `:max_age` |
| `cnp_summary` | Laravel string rule wrapper. Oversized values use the size refusal. | `:attribute`, `:requirement` |
| `cnp_requirement_{any,male,female}_{none,min,max,both}` | Twelve whole noun phrases for the wrapper and custom messages. Include even the conflicting adult and minor combination. Tags set 18 and 17 respectively. | Corresponding `:min_age`, `:max_age`, both or neither |
| `cnp.invalid`, `cnp.gender_mismatch` | Neutral CNP failure including refusal, or failure to meet the configured requirement for the sex encoded in the CNP. | None in defaults. Symfony custom translations also receive `{{ reason }}` or `{{ expected_gender }}` respectively. |
| `cnp.min_age`, `cnp.max_age` | Inclusive policy limits for Symfony and plain PHP. Allow any integer without relying on fixed plural forms. | `{{ min_age }}` or `{{ max_age }}` respectively |

## Runtime and overrides

**Plain PHP.** Construct `Stdnum\Localization\ValidationMessages` with an explicit locale and optional `locale → ID → text` arrays. Pass a known typed reason or one of 16 IDs to `message()`. These are the first eight fieldless slots above, `invalid_gender`, `invalid_county`, `defunct_county`, `invalid_sequence` and the four dotted CNP IDs. The last two age IDs require exactly one integer parameter named `min_age` or `max_age`. All others take none. The presenter never evaluates policy. Unknown reasons use `invalid_identifier`. For each locale try the exact application ID, a shared `invalid_component` override where applicable, then the bundled slot. The 12 flat `plain_*` entries are internal.

Both separators work in plain PHP. Exact application tags precede compatible parents and English. For legacy requests, try the requested spelling before its alias at each compatible level. For example, `iw_IL` tries `iw_IL`, `he_IL`, `iw`, `he`, then `en`. The same order applies to `in` → `id` and `tl` → `fil`. Chinese Hans/CN/SG map to `zh_CN` and Hant/TW/HK/MO to `zh_TW`, with explicit script first. Serbian `sr_ME` defaults to Latin and can fall back to `sr_Latn`. Explicit script wins. For example, `sr_Cyrl_ME` tries `sr_Cyrl` and `sr` before English, skipping the Latin regional default. Portuguese `pt_BR` may fall back to European `pt`. Bare `zh` and `no` select no variant. Preserve unknown explicit scripts. These are lookup rules for application maps too. Only the two reference locales are bundled.

**Laravel.** Use `vendor/stdnum/<locale>/validation.php` under the application's language root. Strip `field.` from field IDs. Keep flat dotted or fully nested type overrides. Each type/reason key gets the host's fallback chain before the reason and generic keys. Stock Laravel does not infer a parent for `ro_RO`. A partial override can pair a fallback label with text from another locale. Supply matching labels, wrappers and phrases where grammar requires it. Use trusted display names for wildcard fields. Package messages substitute the label when request keys could introduce `:input`. Laravel owns inline, field, class and application messages, including intentional `:input` expansion. Never expose a whole validator or error bag.

**Symfony.** Use application resources such as `translations/validators.ro.yaml`. The generic injected validator and Serializer use `stdnum.types.<id>.<reason>`, `stdnum.<reason>`, then `stdnum.invalid_identifier`. Form and builder-only paths use the ten original English phrases. The four dedicated CNP defaults also remain literal lookup keys. Preserve the schema's exact alias sources, punctuation, parameters and unit IDs when editing targets. Without a usable catalogue the legacy literal can still imply invalidity or include a reason token. Stock type wording belongs to Symfony. The dedicated bundle registers the shared path when needed. For standalone Translation, load the XLIFF first, then app resources, and set the Validator builder's translation domain to `validators`. Keep Form metadata, violation roots and diagnostic objects private.
