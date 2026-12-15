# Validation translations

A message describes a local check. It cannot confirm issuance, authenticity or identity. Core validation, diagnostic exceptions, Faker locales and registry metadata stay independent of the display language.

## Bundled locales

The 76 catalogues cover 73 primary language codes, including all 24 official EU languages. Portuguese, Chinese and Serbian each have two variants. Select a language for the reader independently of the identifier's jurisdiction.

- **A–B** Albanian `sq`, Amharic `am`, Arabic `ar`, Armenian `hy`, Azerbaijani `az`, Belarusian `be`, Bengali `bn`, Bosnian `bs`, Bulgarian `bg`, Burmese `my`.
- **C–D** Catalan `ca`, Chinese (Simplified) `zh_CN`, Chinese (Traditional) `zh_TW`, Croatian `hr`, Czech `cs`, Danish `da`, Dhivehi `dv`, Dutch `nl`, Dzongkha `dz`.
- **E–G** English `en`, Estonian `et`, Faroese `fo`, Filipino `fil`, Finnish `fi`, French `fr`, Georgian `ka`, German `de`, Greek `el`.
- **H–J** Haitian Creole `ht`, Hebrew `he`, Hindi `hi`, Hungarian `hu`, Icelandic `is`, Indonesian `id`, Irish `ga`, Italian `it`, Japanese `ja`.
- **K–L** Kazakh `kk`, Khmer `km`, Korean `ko`, Kyrgyz `ky`, Lao `lo`, Latvian `lv`, Lithuanian `lt`, Luxembourgish `lb`.
- **M–P** Macedonian `mk`, Malay `ms`, Maltese `mt`, Mongolian `mn`, Nepali `ne`, Norwegian Bokmål `nb`, Norwegian Nynorsk `nn`, Pashto `ps`, Persian `fa`, Polish `pl`, Portuguese (Portugal) `pt`, Portuguese (Brazil) `pt_BR`.
- **R–S** Romanian `ro`, Russian `ru`, Serbian (Cyrillic) `sr`, Serbian (Latin) `sr_Latn`, Sinhala `si`, Slovak `sk`, Slovenian `sl`, Spanish `es`, Swahili `sw`, Swedish `sv`.
- **T–V** Tajik `tg`, Tamil `ta`, Thai `th`, Turkish `tr`, Turkmen `tk`, Ukrainian `uk`, Urdu `ur`, Uzbek `uz`, Vietnamese `vi`.

Each locale has one editable `translations/<locale>.json` with 50 canonical slots. The [generator](../../bin/generate-translations.py) deterministically builds `resources/lang/<locale>/validation.php` (52 Laravel and shared plain PHP entries) and `src/Symfony/translations/validators.<locale>.xlf` (33 Symfony units including legacy keys). It also builds the file map and script defaults in [BundledLocales](../../src/Localization/BundledLocales.php). Application-only script metadata does not install a catalogue.

## Review and corrections

English and Romanian are the approved references. The 74 additions were AI-drafted and independently AI-reviewed. Serbian Latin was largely transliterated from Serbian Cyrillic, with six reworded slots. Follow-up review corrected field and identifier terms, grammar, CNP requirements and presentation errors. Fluent human review remains outstanding.

Fluent speakers can [report a translation issue](https://github.com/php-stdnum/php-stdnum/issues) or [submit a correction](../../CONTRIBUTING.md). Include the locale, canonical ID, existing text, intended meaning, proposed wording and a synthetic rendered example. Explain any uncertainty, cite relevant usage and identify your language or technical experience. Check related messages for the same issue. Keep real identifiers and request data out of reports.

Priorities for fluent review include Dzongkha technical phrasing, Faroese object terminology, the Luxembourgish pronunciation of CNP, Pashto verb forms, Dhivehi and Kyrgyz developer vocabulary and checksum terminology in Haitian Creole, Khmer, Burmese and Sinhala. A choice between understandable terms can stay open with its rationale recorded. A missing translation, known material error or uncertain validation condition blocks release until resolved. A passing checker establishes structural integrity only.

## Editing or adding a locale

1. Compare the [English](../../translations/en.json) and [Romanian](../../translations/ro.json) references and the message context below. For a wording correction edit the locale’s JSON. For an approved addition provide the `locale` string and a complete `messages` object, register the ID once in `LOCALES` in the [schema](../../translations/schema.py) and check `DEFAULT_SCRIPTS`. Use lowercase language, title-case script and uppercase region separated by underscores. XLIFF metadata uses hyphens. An explicit script such as `sr_Latn` is self-describing. For a new default, review [CLDR likely subtags](https://www.unicode.org/reports/tr35/#Likely_Subtags) and regional exceptions and enter the ID once under its script.
2. Write one nonempty UTF-8 NFC plain-text string per slot. Preserve every specified parameter exactly once, in natural order, and the exact case of CNP and configuration tokens. Never insert markup, bidi controls, raw input, a reason code, an exception, identity data or decoded attributes. Review mixed-direction output with Latin labels, punctuation and numerals in the actual renderer.
3. A whole English copy always fails. The generator also compares each non-English message with the same English ID. Shared words are fine. If the entire string legitimately matches, justify that exact `(locale, canonical ID)` in `ENGLISH_COPY_EXCEPTIONS` in the schema. Give evidence for the shared wording in the review. For example, Filipino `resource_label` uses the technical loanword `identifier`. An empty reason or an exception for another ID or locale cannot authorize the match.
4. Run `composer generate-translations`, `composer check-translations` and `python3 tests/Integration/test_translations.py` with Python 3 and the PHP CLI. The check compares two builds in memory and verifies the committed bytes. Run `vendor/bin/pest --parallel --processes=28` and the [applicable installed hosts and quality checks](testing.md). Exercise script and regional distinctions, application overrides, neutral labels and failure paths in all applicable presenters.
5. Read complete sentences with field names, the Resource label, all twelve wrapper and phrase combinations at the actual tag limits (18 and 17), and separate age templates at 0, 1, 2, 17, 18 and custom bounds. Check inclusive limits, sex, negation, refusal versus invalidity and privacy. Match the grammatical case of the wrapper. If the meaning itself needs correction, review the English reference first and revisit every affected locale. Record drafting, technical checks, semantic review, independent fluent review and any native review separately, including what remains outstanding.
6. Review the entire diff. Commit one coherent correction or locale at a time with a short Conventional Commit subject. Include the canonical JSON, affected generated PHP, XLIFF and index, necessary schema changes and any behavioral regression tests together. Never edit generated files by hand. Keep unrelated tooling changes separate.

## Punctuation and visible text

Write protected literals exactly once. They may touch other scripts, as in `CNPを` or `CNP를`. Keep ASCII word, package and configuration names distinct. An attached colon can mark an inflection, as in `CNP:n` or `CNP:tä`. Reserved names such as `:input` and `:attribute` remain tokens even inside a word.

Keep Laravel parameters lowercase and separate from each other. A colon or colon-prefixed ASCII fragment before a parameter can combine with the substituted field name, label or requirement to create a new placeholder on older hosts. Use `項目:attributeの` or `:attribute'ın` where natural. Rephrase suffixes such as `:attribute-nak` or `:attributenya` that extend the ASCII token. Check both the wrapper and each complete requirement. Application messages and display names remain the application's responsibility.

Give every message visible content. Keep combining marks, variation selectors and ZWJ or ZWNJ where the script needs them. Fillers, marks, join controls and separators alone do not suffice. The generator and presenter check token boundaries with these marks and controls removed as well as in the original text. Neither accepts bidi controls. Set direction and isolate mixed-direction labels in the renderer.

For [word breaks](https://www.unicode.org/versions/Unicode17.0.0/core-spec/chapter-16/) in Khmer, Lao, Thai and Myanmar, a single U+200B zero-width space may occur between letters of the same basic script block, after any attached marks on the first letter. Keep it away from placeholders, punctuation and message edges. Check segmentation in context with a fluent reviewer.

The generator requires NFC and checks the package's protected literals, parameter inventory and forbidden content. Plain PHP overrides are trusted application text. The presenter checks UTF-8 without normalizing or enforcing package wording. It supports only the two age parameters below. Keep the spaces inside their double braces. Ordinary percentages are allowed in overrides, placeholder syntax such as `%s` is forbidden.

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

Both separators work in plain PHP. Exact application tags precede compatible parents and English. For legacy requests, try the requested spelling before its alias at each compatible level. For example, `iw_IL` tries `iw_IL`, `he_IL`, `iw`, `he`, then `en`. The same order applies to `in` → `id` and `tl` → `fil`. Chinese Hans/CN/SG map to `zh_CN` and Hant/TW/HK/MO to `zh_TW`, with explicit script first. Serbian `sr_ME` defaults to Latin and can fall back to `sr_Latn`. Explicit script wins. For example, `sr_Cyrl_ME` tries `sr_Cyrl` and `sr` before English, skipping the Latin regional default. Portuguese `pt_BR` may fall back to European `pt`. Bare `zh` and `no` select no variant. Preserve unknown explicit scripts. These are lookup rules for application maps too. Without application entries, `no` and `no_NO` reach English. Use `nb` or `nn` explicitly.

Overrides apply at each candidate in turn. For `sr-Latn-ME` the order is `sr_Latn_ME`, `sr_Latn`, `sr_ME`, `en`. The bundled script entry beats an application regional entry. For `zh-Hant-HK` it is `zh_Hant_HK`, `zh_Hant`, `zh_TW`, `en`. An application `zh_HK` entry is skipped. Put custom text at the exact or script level for these requests. Laravel and Symfony use their own locale policies.

The generated script table also covers application-only locales. Only `BundledLocales::FILES` selects physical catalogues. A script can be dropped for a compatible parent. For example, `fr_Latn_CA` tries `fr_Latn`, `fr_CA` and `fr` after the exact tag. Regional script differences also matter. An `az_Latn_IR` request can use `az` but skips the Arabic-script `az_IR`. A request for `az_IR` without a script can use `az_Arab` and skips Latin `az`. Unrecognized explicit scripts stay intact until the English fallback.

**Laravel.** Use `vendor/stdnum/<locale>/validation.php` under the application's language root. Strip `field.` from field IDs. Keep flat dotted or fully nested type overrides. Each type/reason key gets the host's fallback chain before the reason and generic keys. Stock Laravel does not infer a parent for `ro_RO`. A partial override can pair a fallback label with text from another locale. Supply matching labels, wrappers and phrases where grammar requires it. Use trusted display names for wildcard fields. Package messages substitute the label when request keys could introduce `:input`. Laravel owns inline, field, class and application messages, including intentional `:input` expansion. Never expose a whole validator or error bag.

**Symfony.** Use application resources such as `translations/validators.ro.yaml`. The generic injected validator and Serializer use `stdnum.types.<id>.<reason>`, `stdnum.<reason>`, then `stdnum.invalid_identifier`. Form and builder-only paths use the ten original English phrases. The four dedicated CNP defaults also remain literal lookup keys. Preserve the schema's exact alias sources, punctuation, parameters and unit IDs when editing targets. Without a usable catalogue the legacy literal can still imply invalidity or include a reason token. Stock type wording belongs to Symfony. The dedicated bundle exposes the shared directory at its native bundle position when the generic bundle is absent and it owns discovery. It adjusts the dedicated bundle’s metadata path to `src/Symfony`. Review any future conventional resource directories there for unintended discovery. Later bundles, configured translation paths and the application translation directory retain their native precedence. Symfony controls translator availability. For standalone Translation, load the XLIFF first, then app resources, and set the Validator builder's translation domain to `validators`. Keep Form metadata, violation roots and diagnostic objects private.
