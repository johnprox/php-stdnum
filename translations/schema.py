# SPDX-License-Identifier: MIT
"""Authoring slots, caller context and projections. Alias sources are public lookup IDs."""

# Only these locales have bundled catalogues.
LOCALES = (
    "en", "ro", "fr", "de", "es", "it", "nl", "pl", "ja", "zh_CN",
    "zh_TW", "ko", "pt", "pt_BR", "tr", "ru", "uk", "id", "hi", "cs",
    "el", "vi", "ar", "he", "bg", "hr", "ca", "da", "sv", "nb",
    "nn", "sk", "sl", "sr", "sr_Latn", "bs", "mk", "bn", "ms", "th",
    "fa", "ur", "is", "fo", "fi", "et", "lv", "lt", "hu", "ga",
    "mt", "lb", "be", "sq", "hy", "ka", "az", "ne", "si", "ta",
    "km", "lo", "my", "mn", "fil", "am", "sw", "kk", "ky", "tg",
    "tk", "uz", "ht", "ps", "dz", "dv",
)

# (locale, canonical message ID) -> why the entire English text is also idiomatic here.
ENGLISH_COPY_EXCEPTIONS = {
    ("fil", "resource_label"): "The Filipino ISBN User’s Manual uses the loanword identifier for standard numbers.",
}

# Plain PHP script policy for application overrides and planned catalogues.
# Explicit scripts (sr_Latn) are self-describing. Include regional exceptions
# so e.g. mn_Cyrl_CN never consults a traditional Mongolian mn_CN override.
# Reviewed against Unicode CLDR 49 likely subtags (© 1991–2026 Unicode, Inc.,
# LICENSES/Unicode-3.0.txt). Chinese retains its narrower product mappings.
# https://cdn.jsdelivr.net/npm/cldr-core@49.0.0/supplemental/likelySubtags.json
DEFAULT_SCRIPTS = {
    "Arab": ("ar", "fa", "ps", "ur", "az_IQ", "az_IR", "kk_AF", "kk_CN", "kk_IR",
             "kk_MN", "ky_CN", "ms_CC", "tg_PK", "uz_AF"),
    "Armn": ("hy",),
    "Beng": ("bn",),
    "Cyrl": ("be", "bg", "kk", "ky", "mk", "mn", "ru", "sr", "tg", "uk", "az_RU", "uz_CN"),
    "Deva": ("hi", "ne"),
    "Ethi": ("am",),
    "Geor": ("ka",),
    "Grek": ("el",),
    "Hans": ("zh_CN",),
    "Hant": ("zh_TW",),
    "Hebr": ("he",),
    "Jpan": ("ja",),
    "Khmr": ("km",),
    "Kore": ("ko",),
    "Laoo": ("lo",),
    "Latn": ("az", "bs", "ca", "cs", "da", "de", "en", "es", "et", "fi", "fil", "fo", "fr",
             "ga", "hr", "ht", "hu", "id", "is", "it", "lb", "lt", "lv", "ms", "mt", "nb",
             "nl", "nn", "pl", "pt", "pt_BR", "ro", "sk", "sl", "sq", "sv", "sw", "tk", "tr",
             "uz", "vi", "ky_TR", "sr_ME", "sr_RO", "sr_TR"),
    "Mong": ("mn_CN",),
    "Mymr": ("my",),
    "Sinh": ("si",),
    "Taml": ("ta",),
    "Thaa": ("dv",),
    "Thai": ("th",),
    "Tibt": ("dz",),
}

# Field messages need an attribute. Neutral equivalents double as Symfony targets.
# Order fixes standalone_0 through standalone_9, independent of the display wording.
ALIASES = {
    "invalid_identifier": "The value is not a valid identifier.",
    "invalid_format": "The identifier has an invalid format.",
    "invalid_length": "The identifier has an invalid length.",
    "invalid_checksum": "The identifier has an invalid checksum.",
    "invalid_date": "The identifier has an invalid date.",
    "invalid_component": "The identifier has an invalid component.",
    "unsupported_identifier_class": "This identifier belongs to an unsupported identifier class.",
    "input_too_large": "The identifier input exceeds the inspection limit.",
    "invalid_type": "The value must be a string or a matching identifier object.",
    "wrong_identifier_type": "The identifier object has the wrong registered type.",
}
COMPONENTS = ("invalid_gender", "invalid_county", "defunct_county", "invalid_sequence")
PRESENTATION = ("unsupported_representation", "invalid_target", "invalid_context",
                "presentation_failed", "serializer_unavailable")
# Keep contextual lookups after the original structural and CNP aliases.
REQUIREMENTS = {
    "requirement_mismatch": "The identifier does not meet the requirement.",
    "requirement_unavailable": "The identifier does not provide enough information to determine whether the requirement is met.",
}
# Legacy custom translations can still use reason and expected_gender. Default targets omit both.
CNP_ALIASES = {
    "cnp.invalid": "The value is not a valid CNP: {{ reason }}.",
    "cnp.gender_mismatch": "The CNP must encode a {{ expected_gender }} person.",
    "cnp.min_age": "The CNP must encode an age of at least {{ min_age }}.",
    "cnp.max_age": "The CNP must encode an age of at most {{ max_age }}.",
}
PROTECTED = {"serializer_unavailable": ("symfony/serializer", "stdnum.serializer.enabled")}

# Slot -> required target parameters, each exactly once. See docs/development/translations.md.
SLOTS = {"field." + key: (":attribute",) for key in ALIASES}
SLOTS["field.identifier_object_required"] = (":attribute",)
SLOTS.update({key: () for key in (*ALIASES, *PRESENTATION)})
SLOTS.update({
    "resource_label": (),
    "cnp_string": (":attribute",),
    "cnp_invalid": (":attribute",),
    "cnp_male": (":attribute",),
    "cnp_female": (":attribute",),
    "cnp_min_age": (":attribute", ":min_age"),
    "cnp_max_age": (":attribute", ":max_age"),
    "cnp_summary": (":attribute", ":requirement"),
})
for sex in ("any", "male", "female"):
    for bounds, tokens in [("none", ()), ("min", (":min_age",)), ("max", (":max_age",)),
                           ("both", (":min_age", ":max_age"))]:
        SLOTS[f"cnp_requirement_{sex}_{bounds}"] = tokens
SLOTS.update({
    "cnp.invalid": (),
    "cnp.gender_mismatch": (),
    "cnp.min_age": ("{{ min_age }}",),
    "cnp.max_age": ("{{ max_age }}",),
})
SLOTS.update({key: () for key in REQUIREMENTS})

for key in SLOTS:
    if key.startswith("cnp_requirement_") or key in {
            "cnp_invalid", "cnp_male", "cnp_female", "cnp.invalid", "cnp.gender_mismatch"}:
        PROTECTED[key] = ("CNP",)

# Retain the original key order and individually overridable component keys.
FIELDS = ("invalid_identifier", "invalid_format", "invalid_length", "invalid_checksum",
          "invalid_component", "invalid_date", *COMPONENTS, "invalid_type", "identifier_object_required",
          "wrong_identifier_type", "unsupported_identifier_class", "input_too_large")
NAMED = (*tuple(ALIASES)[:8], *COMPONENTS, "invalid_type", "wrong_identifier_type")
NEUTRAL = (*tuple(ALIASES)[:8], *CNP_ALIASES, *REQUIREMENTS)


def shared(key):
    return "invalid_component" if key in COMPONENTS else key


# Flat PHP key -> slot. The plain namespace is private to the presenter.
PHP = {key: "field." + shared(key) for key in FIELDS}
PHP.update({key: key for key in PRESENTATION})
PHP.update({key: key for key in SLOTS if key == "resource_label" or key.startswith("cnp_")})
PHP.update({"plain_" + key.replace(".", "_"): key for key in NEUTRAL})
PHP.update({key: key for key in REQUIREMENTS})

# XLIFF unit ID, slot, literal lookup key (None means named lookup).
UNITS = (
    *((key, shared(key), None) for key in NAMED),
    *((f"standalone_{n}", key, phrase) for n, (key, phrase) in enumerate(ALIASES.items())),
    *((key, key, None) for key in PRESENTATION),
    *((key.replace(".", "_"), key, phrase) for key, phrase in CNP_ALIASES.items()),
    *((key, key, None) for key in REQUIREMENTS),
    *((f"standalone_{n}", key, phrase) for n, (key, phrase) in enumerate(REQUIREMENTS.items(), start=len(ALIASES))),
)
