# SPDX-License-Identifier: MIT
"""Discriminate packaging faults even if both ZIP builders make the same mistake."""
from pathlib import Path
import hashlib
import importlib.util
import stat
import tempfile
import unittest
from unittest import mock
import warnings
import zipfile

spec = importlib.util.spec_from_file_location('distribution', Path(__file__).with_name('check-distribution.py'))
distribution = importlib.util.module_from_spec(spec)
spec.loader.exec_module(distribution)


class DistributionTests(unittest.TestCase):
    def setUp(self):
        temporary = tempfile.TemporaryDirectory()
        self.addCleanup(temporary.cleanup)
        self.root = Path(temporary.name)
        self.commit = 'b'*40
        self.files = {name: name.encode() for name in distribution.REQUIRED}
        self.files.update({
            'src/Algorithm/Iso7064Mod11_10.php': b'algorithm',
            'src/CA/Sin.php': b'number',
            'src/Symfony/translations/validators.pt_BR.xlf': b'translation',
            'resources/lang/pt_BR/validation.php': b'catalogue',
            'LICENSES/CC-BY-4.0.txt': b'licence',
        })
        self.tracked = dict(self.files)
        self.tracked.update({'.gitattributes': b'/docs export-ignore', 'docs/guide.md': b'dev guide',
                             'src/Registry/InventoryDoc.php': b'writer', 'resources/registry/faker-quality.json': b'input'})
        self.build_source()
        self.archives(self.files)
        self.verify()

    def build_source(self):
        tree = bytearray()
        for name, content in self.tracked.items():
            path = self.root/'source'/name
            path.parent.mkdir(parents=True, exist_ok=True)
            path.write_bytes(content)
            blob = hashlib.sha1(b'blob %d\0'%len(content)+content).hexdigest()
            tree.extend(f'100644 blob {blob}\t{name}\0'.encode())
        self.tree = bytes(tree)

    def archives(self, files, *, omit_composer=(), commit=None):
        for archive in ('php-stdnum.zip', 'composer-dist.zip'):
            with zipfile.ZipFile(self.root/archive, 'w') as stream:
                if archive == 'php-stdnum.zip':
                    stream.comment = (commit or self.commit).encode()
                    stream.writestr('src/', b'')
                for name, content in files.items():
                    if archive == 'composer-dist.zip' and name in omit_composer:
                        continue
                    stream.writestr(name, content)

    def verify(self):
        with mock.patch.object(distribution.subprocess, 'check_output', return_value=self.tree):
            self.assertEqual(len(self.files), distribution.check(self.root, self.commit))

    def test_exact_git_and_composer_members(self):
        self.verify()

    def test_unknown_committed_path_in_both_archives(self):
        for path in ('CLAUDE.local.json', 'unlisted/test.txt', 'resources/lang/local.env', 'src/Registry/notes.txt'):
            with self.subTest(path=path):
                self.tracked[path] = b'private material'
                self.build_source()
                self.archives({**self.files, path: self.tracked[path]})
                with self.assertRaisesRegex(ValueError, 'Unexpected'):
                    self.verify()

    def test_export_rule_change_leaks_documentation_or_generator(self):
        for name in ('docs/guide.md', 'src/Registry/InventoryDoc.php'):
            self.archives({**self.files, name: self.tracked[name]})
            with self.assertRaisesRegex(ValueError, 'Unexpected'):
                self.verify()

    def test_composer_exclusion_omits_a_runtime_file(self):
        self.archives(self.files, omit_composer=['src/CA/Sin.php'])
        with self.assertRaisesRegex(ValueError, 'Missing'):
            self.verify()

    def test_two_matching_archives_can_both_be_wrong(self):
        missing = dict(self.files)
        del missing['src/CA/Sin.php']
        self.archives(missing)
        with self.assertRaisesRegex(ValueError, 'Missing'):
            self.verify()
        self.archives({**self.files, 'src/CA/Sin.php': b'change'})
        with self.assertRaisesRegex(ValueError, 'Different'):
            self.verify()

    def test_modified_export_cannot_supply_expected_bytes(self):
        path = self.root/'source/src/CA/Sin.php'
        path.write_bytes(b'change')
        self.assertNotEqual(path.read_bytes(), self.files['src/CA/Sin.php'])
        self.archives({**self.files, 'src/CA/Sin.php': path.read_bytes()})
        with self.assertRaisesRegex(ValueError, 'tracked'):
            self.verify()

    def test_extra_file_in_export_fails_even_if_both_builders_omit_it(self):
        (self.root/'source/.git').write_bytes(b'gitdir: private')
        with self.assertRaisesRegex(ValueError, 'export'):
            self.verify()

    def test_wrong_git_reference_fails_with_identical_files(self):
        self.archives(self.files, commit='d'*40)
        with self.assertRaisesRegex(ValueError, 'reference'):
            self.verify()

    def test_duplicate_traversal_and_link_members_fail_before_extraction(self):
        link = zipfile.ZipInfo('src/CA/Sin.php')
        link.external_attr = (stat.S_IFLNK | 0o777) << 16
        for item in ('src/CA/Sin.php', '../outside', '/absolute', 'src/.hidden', link):
            with self.subTest(item=item):
                self.archives(self.files, omit_composer=[link.filename] if item is link else [])
                with warnings.catch_warnings(), zipfile.ZipFile(self.root/'composer-dist.zip', 'a') as archive:
                    warnings.simplefilter('ignore', UserWarning)
                    archive.writestr(item, b'number')
                with self.assertRaisesRegex(ValueError, 'Duplicate|Unexpected|regular'):
                    self.verify()


if __name__ == '__main__':
    unittest.main()
