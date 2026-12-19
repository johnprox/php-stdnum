#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Independent corruptions of disposable contributor inputs and generated outputs."""
from pathlib import Path
import json
import shutil
import subprocess
import sys
import tempfile
import unittest

SOURCE = Path(__file__).resolve().parents[2]


class TranslationTests(unittest.TestCase):
    def setUp(self):
        directory = tempfile.TemporaryDirectory()
        self.addCleanup(directory.cleanup)
        self.root = Path(directory.name)
        for folder in ("translations", "resources/lang", "src/Symfony/translations"):
            shutil.copytree(SOURCE / folder, self.root / folder)
        for name in ("bin/generate-translations.py", "src/Localization/BundledLocales.php"):
            (self.root / name).parent.mkdir(parents=True, exist_ok=True)
            shutil.copyfile(SOURCE / name, self.root / name)
        self.source = self.root / "translations/ro.json"

    def compile(self, *args, error=None):
        run = subprocess.run([sys.executable, "bin/generate-translations.py", *args],
                             cwd=self.root, text=True, capture_output=True)
        if error is None:
            self.assertEqual(run.returncode, 0, run.stderr)
        else:
            self.assertNotEqual(run.returncode, 0)
            self.assertIn(error, run.stderr)
            self.assertNotIn("Traceback", run.stderr)

    def test_missing_registered_source(self):
        path = self.root / "translations/tg.json"
        path.unlink()
        self.assertFalse(path.exists())
        self.compile(error="missing catalogue source: translations/tg.json")

    def test_single_english_copy_needs_a_justified_exception_for_that_slot(self):
        path = self.root / "translations/de.json"
        data = json.loads(path.read_bytes())
        english = json.loads((self.root / "translations/en.json").read_bytes())["messages"]
        key = "field.invalid_format"
        self.assertNotEqual(data["messages"][key], english[key])
        data["messages"][key] = english[key]
        path.write_text(json.dumps(data), encoding="utf-8")
        self.assertEqual(json.loads(path.read_bytes())["messages"][key], english[key])
        self.compile(error="de.field.invalid_format: untranslated")

        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        for locale, slot, reason in [
            ("ro", key, "Different locale"),
            ("de", "invalid_format", "Different ID"),
            ("de", key, "   "),
            ("de", key, "Shared wording in this test catalogue"),
        ]:
            with self.subTest(locale=locale, slot=slot, reason=reason):
                entry = f"\nENGLISH_COPY_EXCEPTIONS[{locale!r}, {slot!r}] = {reason!r}\n"
                schema.write_bytes(original + entry.encode())
                self.assertNotEqual(schema.read_bytes(), original)
                if locale == "de" and slot == key and reason.strip():
                    self.compile()
                    self.compile("--check")
                else:
                    self.compile(error="de.field.invalid_format: untranslated")

    def test_english_copy_exceptions_must_name_current_copies(self):
        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        self.compile("--check")  # The justified Filipino resource label is a current copy.
        for key in [("zz", "resource_label"), ("en", "invalid_format"),
                    ("de", "unknown"), ("de", "invalid_format"), "de"]:
            with self.subTest(key=key):
                entry = f"\nENGLISH_COPY_EXCEPTIONS[{key!r}] = 'Unused exception'\n"
                schema.write_bytes(original + entry.encode())
                self.assertNotEqual(schema.read_bytes(), original)
                self.compile("--check", error=f"unused English copy exception: {key!r}")

    def test_english_copy_exceptions_require_a_justification(self):
        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        for reason in [None, "", "   ", "\u200b"]:
            with self.subTest(reason=reason):
                entry = f"\nENGLISH_COPY_EXCEPTIONS['fil', 'resource_label'] = {reason!r}\n"
                schema.write_bytes(original + entry.encode())
                self.assertNotEqual(schema.read_bytes(), original)
                self.compile(error="fil.resource_label: untranslated English copy")

    def test_exceptions_cannot_authorize_an_entire_english_catalogue(self):
        path = self.root / "translations/de.json"
        original = path.read_bytes()
        data = json.loads((self.root / "translations/en.json").read_bytes())
        data["locale"] = "de"
        path.write_text(json.dumps(data), encoding="utf-8")
        self.assertNotEqual(path.read_bytes(), original)
        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        schema.write_bytes(original + b"\nENGLISH_COPY_EXCEPTIONS.update({('de', k): 'Shared' for k in SLOTS})\n")
        self.assertNotEqual(schema.read_bytes(), original)
        self.compile(error="de: untranslated English copy")

    def test_english_requirement_text_must_match_the_symfony_lookup_phrase(self):
        path = self.root / "translations/en.json"
        original = path.read_bytes()
        for key in ("requirement_mismatch", "requirement_unavailable"):
            with self.subTest(key=key):
                data = json.loads(original)
                text = "The identifier needs a different check."
                self.assertNotEqual(data["messages"][key], text)
                data["messages"][key] = text
                path.write_text(json.dumps(data), encoding="utf-8")
                self.assertEqual(json.loads(path.read_bytes())["messages"][key], text)
                error = f"en.{key}: expected the Symfony lookup phrase"
                self.compile(error=error)
                self.compile("--check", error=error)

    def test_requirement_slots_exclude_values_and_machine_reasons(self):
        original = self.source.read_bytes()
        for key in ("requirement_mismatch", "requirement_unavailable"):
            for text, error in [("Date :input", "parameters"), ("Age {{ min_age }}", "parameters"),
                                ("Error " + key, "unsafe")]:
                with self.subTest(key=key, text=text):
                    data = json.loads(original)
                    self.assertIn(key, data["messages"])
                    data["messages"][key] = text
                    self.source.write_text(json.dumps(data), encoding="utf-8")
                    self.assertEqual(json.loads(self.source.read_bytes())["messages"][key], text)
                    self.compile("--check", error=error)

    def test_bad_source(self):
        original = self.source.read_bytes()
        for old, new, error in [
            ('"ro"', '"RO"', "metadata"),
            ('"locale"', '"loc\\u0061le": "ro", "locale"', "duplicate"),
            ('"messages": {', '"messages": {"invalid_format": "x",', "duplicate"),
            ('"messages": {', '"messages": {"extra": "x",', "unknown"),
            ('"resource_label": "identificator",', '', "missing"),
            ('"identificator"', '"  "', "empty"),
            ("identificator\"", "s\u0326\"", "NFC"),
            ("identificator\"", "\u202eabc\"", "control"),
            (":attribute", ":input", "parameters"),
            (":attribute", ":attribute :attribute", "parameters"),
            (":requirement", "", "parameters"),
            ("{{ min_age }}", "{{ max_age }}", "parameters"),
            ("{{ max_age }}", "{{ reason }}", "parameters"),
            ('"identificator"', '"{{ value }}"', "parameters"),
            ('"identificator"', '"<b>input</b>"', "unsafe"),
            ('"identificator"', '"invalid_checksum"', "unsafe"),
            ('"identificator"', '"\u200d"', "empty"),
            ("CNP-ul", "ZZZ-ul", "preserve"),
            ("symfony/serializer", "another/serializer", "preserve"),
            ("stdnum.serializer.enabled", "stdnum.serializer.invalid", "preserve"),
        ]:
            with self.subTest(old=old, new=new):
                damaged = original.replace(old.encode(), new.encode(), 1)
                self.assertNotEqual(damaged, original)
                self.source.write_bytes(damaged)
                self.compile("--check", error=error)
        self.source.write_bytes(original + b"\xff")
        self.compile("--check", error="utf-8")

    def test_suffixes_and_complex_scripts_survive_both_formats(self):
        data = json.loads(self.source.read_bytes())
        data["messages"].update({
            "cnp.invalid": "CNP:tä ei voitu vahvistaa.",
            "cnp.gender_mismatch": "CNP:n",
            "cnp_invalid": ":attribute / CNP:n",
            "cnp.min_age": "CNP:n {{ min_age }}",
            "field.invalid_date": "項目:attributeが無効です。",
            "invalid_component": "بررسی نمی\u200cشود / क्\u200dष / ক্\u200cষ / رَقْم",
        })
        self.source.write_text(json.dumps(data), encoding="utf-8")
        self.compile()
        self.compile("--check")
        for path in ("resources/lang/ro/validation.php", "src/Symfony/translations/validators.ro.xlf"):
            result = (self.root / path).read_text(encoding="utf-8")
            for key in ("cnp.invalid", "cnp.gender_mismatch", "cnp.min_age", "invalid_component"):
                self.assertIn(data["messages"][key], result)
        php = self.root / "resources/lang/ro/validation.php"
        self.assertIn(data["messages"]["field.invalid_date"], php.read_text(encoding="utf-8"))

    def test_protected_literals_against_unspaced_scripts(self):
        data = json.loads((SOURCE / "translations/ro.json").read_bytes())
        for phrase in ("CNPを確認", "无法验证CNP。", "CNP未表明", "CNP를", "ตรวจCNPได้",
                       "ពិនិត្យCNP", "ກວດCNP", "CNPကို", "الـCNP"):
            with self.subTest(phrase=phrase):
                data["messages"]["cnp.invalid"] = phrase
                self.source.write_text(json.dumps(data), encoding="utf-8")
                self.compile()
        data["messages"]["serializer_unavailable"] = "symfony/serializerを導入してstdnum.serializer.enabledを設定"
        self.source.write_text(json.dumps(data), encoding="utf-8")
        self.compile()

    def test_protected_literals_are_complete_ascii_tokens(self):
        for literal, corrupt in [
            ("CNP", "A\u200dCNP"), ("CNP", "CNP\u034fX"), ("CNP", "C\u200cNP"),
            ("CNP", "A\u200dCNP C\u200dNP"),
            ("CNP", "ACNP"), ("CNP", "CNP2"), ("CNP", "CNP_extra"), ("CNP", "CNP.CNP"),
            ("CNP", "CNP CNP"), ("CNP", "CNp"), ("CNP", "C/N/P"),
            ("symfony/serializer", "custom-symfony/serializer"),
            ("symfony/serializer", "symfony/serializer-extra"),
            ("stdnum.serializer.enabled", "stdnum.serializer.enabled-extra"),
            ("symfony/serializer", "vendor/symfony/serializer"),
            ("symfony/serializer", "symfony/serializer/extra"),
            ("symfony/serializer", "symfony/serializers"),
            ("stdnum.serializer.enabled", "stdnum.serializer.enabled.option"),
            ("stdnum.serializer.enabled", "x.stdnum.serializer.enabled"),
            ("stdnum.serializer.enabled", "stdnum.serializer.enabled_1"),
        ]:
            with self.subTest(corrupt=corrupt):
                data = json.loads((SOURCE / "translations/ro.json").read_bytes())
                key = "cnp.invalid" if literal == "CNP" else "serializer_unavailable"
                original = data["messages"][key]
                data["messages"][key] = original.replace(literal, corrupt)
                self.assertNotEqual(data["messages"][key], original)
                self.source.write_text(json.dumps(data), encoding="utf-8")
                self.compile(error="preserve " + literal)

    def test_lexical_colons_do_not_hide_template_corruption(self):
        data = json.loads(self.source.read_bytes())
        for key, bad, error in [
            ("cnp.invalid", "CNP:n :unknown", "parameters"),
            ("cnp.invalid", "CNP:InputValue", "parameters"),
            ("cnp.invalid", "CNP:ATTRIBUTE", "parameters"),
            ("cnp.invalid", "CNP:in\u200dput", "parameters"),
            ("cnp.invalid", "CNP:n {{ reason }}", "parameters"),
            ("cnp.invalid", "文字invalid_checksumをCNP", "unsafe"),
            ("cnp.invalid", "CNP:n %value%", "unsafe"),
            ("cnp.invalid", "Cnp:n", "preserve"),
            ("cnp_invalid", "CNP :attribute-nak", "parameters"),
            ("cnp_invalid", "CNP :attributenya", "parameters"),
            ("cnp_invalid", "CNP :attribute\u034fut", "parameters"),
            ("cnp_invalid", "CNP:n :attribute_typo", "parameters"),
            ("cnp_invalid", "CNP:n :attr\u200dibute", "parameters"),
            ("cnp_invalid", "CNP:n :attribute :attribute", "parameters"),
            ("cnp_invalid", "CNP:n", "parameters"),
            ("cnp.min_age", "{{ min_age }}:unknown", "parameters"),
            ("cnp.min_age", "CNP\u200d:unknown {{ min_age }}", "parameters"),
            ("cnp.min_age", "CNP:n {{min_age}}", "parameters"),
            ("cnp.min_age", "CNP:n {{ min_age }} {{ min_age }}", "parameters"),
        ]:
            with self.subTest(key=key, bad=bad):
                original = data["messages"][key]
                self.assertNotEqual(bad, original)
                data["messages"][key] = bad
                self.source.write_text(json.dumps(data), encoding="utf-8")
                self.compile(error=error)
                data["messages"][key] = original

    def test_laravel_parameter_boundaries(self):
        # A display name, fallback label or phrase may complete an active
        # token during a later pass of historical Laravel interpolation.
        for key, bad in [
            ("field.invalid_format", "x::attribute"),
            ("field.invalid_type", "x:i:attribute"),
            ("field.invalid_length", "x:inp:attribute"),
            ("field.input_too_large", "x:INpU:attribute"),
            ("cnp_string", "x:AttR:attribute"),
            ("cnp_invalid", "CNP x:in\u200dpu:attribute"),
            ("cnp_female", "CNP x:\u200c:attribute"),
            ("cnp_summary", ":attribute:requirement"),
            ("cnp_summary", ":requirement:attribute"),
            ("cnp_summary", ":requirement\u200d:attribute"),
            ("cnp_summary", ":attribute x:in:requirement"),
            ("cnp_min_age", ":min_age:attribute"),
            ("cnp_max_age", ":attribute x::max_age"),
            ("cnp_requirement_any_min", "CNP x:inp:min_age"),
            ("cnp_requirement_female_both", "CNP :max_age:min_age"),
        ]:
            with self.subTest(key=key, bad=bad):
                data = json.loads((SOURCE / "translations/ro.json").read_bytes())
                self.assertNotEqual(data["messages"][key], bad)
                data["messages"][key] = bad
                self.source.write_text(json.dumps(data), encoding="utf-8")
                self.compile(error="parameter boundary")

    def test_contextual_breaks_and_marks(self):
        data = json.loads(self.source.read_bytes())
        text = ("ភាសា\u200bខ្មែរ / ภาษา\u200bไทย / ພາສາ\u200bລາວ / မြန်မာ\u200bစာ / "
                "ᠠ\u180b / 漢\U000e0100 / שָׁלוֹם / رَقْم")
        data["messages"]["invalid_date"] = text
        data["messages"]["cnp_min_age"] = "項目:attributeの年齢は:min_age歳以上です。"
        data["messages"]["field.invalid_type"] = ":attribute'ın türü"
        self.source.write_text(json.dumps(data), encoding="utf-8")
        self.compile()
        self.compile("--check")
        for path in ("resources/lang/ro/validation.php", "src/Symfony/translations/validators.ro.xlf"):
            self.assertIn(text, (self.root / path).read_text(encoding="utf-8"))

    def test_controls_cannot_hide_interpolation_or_literals(self):
        for text, error in [
            ("\u200bខ្មែរ", "control"), ("ខ្មែរ\u200b", "control"),
            ("ខ្មែរ\u200b\u200bខ្មែរ", "control"), ("ខ្មែរ\u200bไทย", "control"),
            ("\u17b6\u200bខ្មែរ", "control"), ("ខ្មែរ។\u200bខ្មែរ", "control"), ("ខ្មែរ\u200b។", "control"), ("ខ្មែរ\u200b\u17b6", "control"),
            ("x\u200by", "control"), ("CNP:in\u200bput", "control"),
            ("\u061cنص", "control"), ("\u200fשלום", "control"), ("\u200eabc", "control"),
            ("\u2066abc\u2069", "control"), ("\u202dabc", "control"),
            ("CNP:in\u034fput", "parameters"), ("CNP:in\ufe0fput", "parameters"),
            ("CNP:in\u3164put", "parameters"), ("CNP:in\u0332put", "parameters"),
        ]:
            with self.subTest(text=text):
                data = json.loads((SOURCE / "translations/ro.json").read_bytes())
                data["messages"]["invalid_date"] = text
                self.source.write_text(json.dumps(data), encoding="utf-8")
                self.compile(error=error)

    def test_blank_or_non_rendering_only(self):
        data = json.loads(self.source.read_bytes())
        for blank in ("\u3164", "\u2800", "\u115f", "\u1160", "\uffa0", "\u034f", "\u0301",
                      "\u093e", "\u20dd", "\ufe0f", "\u3164\u200c\u0301\u2800", "\u3000"):
            with self.subTest(blank=blank):
                data["messages"]["invalid_date"] = blank
                self.source.write_text(json.dumps(data), encoding="utf-8")
                self.compile(error="empty")

    def test_schema_cannot_rename_frozen_lookups_during_regeneration(self):
        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        for old, new in [
            (b"The value is not a valid identifier.", b"The identifier could not be validated."),
            (b"{{ reason }}.", b"{{ error }}."),
            # Shift all ten original keys past the two contextual aliases.
            (b"standalone_{n}", b"standalone_{n + 12}"),
            (b'"requirement_mismatch"', b'"requirement_failed"'),
            (b'"plain_" + key.replace', b'"plain_other_" + key.replace'),
        ]:
            with self.subTest(old=old):
                damaged = original.replace(old, new, 1)
                self.assertNotEqual(damaged, original)
                schema.write_bytes(damaged)
                self.compile(error="compatibility")

    def test_contextual_aliases_cannot_collide_with_original_lookups(self):
        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        damaged = original.replace(b"standalone_{n}", b"standalone_{n + 1}", 1)
        self.assertNotEqual(damaged, original)
        schema.write_bytes(damaged)
        self.compile(error="invalid projection")

    def test_script_metadata_is_required_and_unambiguous(self):
        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        for change in (
            'DEFAULT_SCRIPTS.pop("Latn")',
            'DEFAULT_SCRIPTS["Cyrl"] += ("ro",)',
            'DEFAULT_SCRIPTS["latn"] = ("zz",)',
            'DEFAULT_SCRIPTS["Latn"] += ("zz-XX",)',
        ):
            with self.subTest(change=change):
                schema.write_bytes(original + b"\n" + change.encode() + b"\n")
                self.assertNotEqual(schema.read_bytes(), original)
                self.compile(error="script metadata")

    def test_application_script_metadata_does_not_bundle_a_catalogue(self):
        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        schema.write_bytes(original + b'\nDEFAULT_SCRIPTS["Latn"] += ("zz",)\n')
        self.assertNotEqual(schema.read_bytes(), original)
        self.compile("--check", error="drift")
        self.compile()
        self.compile("--check")
        probe = r"""
            require 'src/Localization/BundledLocales.php';
            require $argv[1];
            echo json_encode([Stdnum\Localization\MessageLocales::candidates('zz-Latn'),
                isset(Stdnum\Localization\BundledLocales::FILES['zz'])], JSON_THROW_ON_ERROR);
        """
        run = subprocess.run(["php", "-n", "-r", probe, str(SOURCE / "src/Localization/MessageLocales.php")],
                             cwd=self.root, capture_output=True, check=True)
        self.assertEqual(json.loads(run.stdout), [["zz_Latn", "zz", "en"], False])

    def test_drift_and_repeatability(self):
        def files():
            return {p: p.read_bytes() for p in self.root.rglob("*") if p.is_file()}

        before = files()
        self.compile("--check")
        self.assertEqual(before, files())
        for name, old in [("resources/lang/en/validation.php", b"plain_invalid_date"),
                          ("src/Symfony/translations/validators.ro.xlf", b"standalone_0"),
                          ("src/Symfony/translations/validators.sr_Latn.xlf", b"stdnum.requirement_unavailable"),
                          ("resources/lang/zh_TW/validation.php", b"plain_requirement_mismatch"),
                          ("src/Symfony/translations/validators.en.xlf", b"stdnum.invalid_type"),
                          ("src/Symfony/translations/validators.en.xlf", b"{{ reason }}"),
                          ("src/Localization/BundledLocales.php", b"validation.php")]:
            path = self.root / name
            damaged = before[path].replace(old, b"tampered", 1)
            self.assertNotEqual(damaged, before[path])
            path.write_bytes(damaged)
            self.compile("--check", error="drift")
            self.assertEqual(path.read_bytes(), damaged)
            path.write_bytes(before[path])
        self.compile()
        self.compile()
        self.assertEqual(before, files())

    def test_quotes_backslashes_and_xml(self):
        original = self.source.read_bytes()
        hostile = b"""CNP ' " & \\\\ $variable"""
        data = json.loads(original)
        data["messages"]["invalid_format"] = hostile.decode()
        self.source.write_text(json.dumps(data), encoding="utf-8")
        self.compile()
        self.compile("--check")
        xml = self.root / "src/Symfony/translations/validators.ro.xlf"
        self.assertIn(b' &amp; ', xml.read_bytes())
        self.assertIn(b"\\'", (self.root / "resources/lang/ro/validation.php").read_bytes())


if __name__ == "__main__":
    unittest.main()
