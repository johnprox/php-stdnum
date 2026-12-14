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

    def test_schema_cannot_rename_frozen_lookups_during_regeneration(self):
        schema = self.root / "translations/schema.py"
        original = schema.read_bytes()
        for old, new in [
            (b"The value is not a valid identifier.", b"The identifier could not be validated."),
            (b"{{ reason }}.", b"{{ error }}."),
            (b"standalone_{n}", b"standalone_{n + 1}"),
            (b'"plain_" + key.replace', b'"plain_other_" + key.replace'),
        ]:
            with self.subTest(old=old):
                damaged = original.replace(old, new, 1)
                self.assertNotEqual(damaged, original)
                schema.write_bytes(damaged)
                self.compile(error="compatibility")

    def test_drift_and_repeatability(self):
        def files():
            return {p: p.read_bytes() for p in self.root.rglob("*") if p.is_file()}

        before = files()
        self.compile("--check")
        self.assertEqual(before, files())
        for name, old in [("resources/lang/en/validation.php", b"plain_invalid_date"),
                          ("src/Symfony/translations/validators.ro.xlf", b"standalone_0"),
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
