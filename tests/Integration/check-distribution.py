#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Compare the clean index export and both distribution ZIPs to a full commit ID."""
from pathlib import Path, PurePosixPath
import argparse
import hashlib
import os
import re
import stat
import subprocess
import zipfile


# This inventory is independent of .gitattributes and Composer's archive settings.
# Review additions to runtime resources or package metadata when they land.
REQUIRED = {
    'CHANGELOG.md', 'IDENTIFIERS.md', 'LICENSE', 'NOTICE.md', 'PROVENANCE.md', 'README.md',
    'REUSE.toml', 'composer.json', 'LICENSES/MIT.txt', 'src/Registry/Registry.php',
    'src/Stdnum.php', 'src/Support/functions.php', 'src/Symfony/translations/validators.en.xlf',
    'resources/lang/en/validation.php', 'resources/bank/iban-profiles.generated.php',
    'resources/registry/manifest.generated.php', 'resources/registry/faker-quality.generated.json',
    'resources/doctrine/types.generated.php', 'resources/gs1/dictionary.php',
    'resources/gs1/gs1-syntax-dictionary.txt', 'resources/eu/nace-rev2.php',
    'resources/eu/nace-rev2-labels.php', 'resources/eu/nace-rev21.php',
    'resources/eu/nace-rev21-labels.php', 'resources/eu/nace-matches.php', 'resources/it/README.md', 'resources/it/belfiore.php',
    'resources/it/belfiore.comuni.tsv', 'resources/it/belfiore.esteri.tsv',
    'resources/it/belfiore.esteri-historical.tsv', 'resources/ro/caen-rev2-labels.php',
    'resources/ro/caen-rev3-labels.php', 'resources/us/naics-2022.php',
    'resources/us/naics-2022-labels.php',
}
BUILDERS = {
    'src/Doctrine/TypeGenerator.php', 'src/Registry/FakerQualityGenerator.php',
    'src/Registry/InventoryDoc.php', 'src/Registry/ManifestGenerator.php',
    'src/Registry/ProvenanceDoc.php',
}
LOCALE = r'[a-z]{2,3}(?:_[A-Z][a-zA-Z]{1,3})?'


def ships(name):
    if name in REQUIRED:
        return True
    if name in BUILDERS:
        return False
    return any(re.fullmatch(pattern, name) for pattern in (
        r'LICENSES/[A-Za-z0-9][A-Za-z0-9.-]*\.txt',
        r'src/(?:[A-Z][A-Za-z0-9_]*/)*[A-Z][A-Za-z0-9_]*\.php',
        rf'src/Symfony/translations/validators\.{LOCALE}\.xlf',
        rf'resources/lang/{LOCALE}/validation\.php',
    ))


def expected_files(source, commit):
    if not re.fullmatch(r'[a-f0-9]{40}(?:[a-f0-9]{24})?', commit):
        raise ValueError('Pass the full release commit ID')
    if source.is_symlink() or not source.is_dir():
        raise ValueError('Missing clean source export')
    tree = subprocess.check_output(['git', 'ls-tree', '-rz', '--full-tree', commit])
    tracked = {}
    for entry in tree.split(b'\0')[:-1]:
        fields, raw = entry.split(b'\t', 1)
        mode, kind, oid = fields.split()
        name = os.fsdecode(raw)
        if mode not in (b'100644', b'100755') or kind != b'blob':
            raise ValueError(f'Expected a regular tracked file at {name}')
        tracked[name] = (mode, oid)
    present = set()
    for path in source.rglob('*'):
        if path.is_symlink() or not (path.is_dir() or path.is_file()):
            raise ValueError(f'Unexpected link or special file in export at {path}')
        if path.is_file():
            present.add(path.relative_to(source).as_posix())
    if present != tracked.keys():
        raise ValueError(f'File population differs in export at {min(present ^ tracked.keys())}')
    if not REQUIRED <= present:
        raise ValueError(f'Missing required package file {min(REQUIRED - present)}')
    expected = {}
    for name, (mode, oid) in tracked.items():
        path = source/name
        data = path.read_bytes()
        blob = hashlib.new('sha1' if len(commit) == 40 else 'sha256')
        blob.update(b'blob %d\0' % len(data))
        blob.update(data)
        if blob.hexdigest().encode() != oid or bool(path.stat().st_mode & stat.S_IXUSR) != (mode == b'100755'):
            raise ValueError(f'Export differs from tracked file {name}')
        if ships(name):
            expected[name] = (len(data), hashlib.sha256(data).digest())
    return expected


def check_zip(path, expected, comment):
    directories = {str(d)+'/' for name in expected for d in PurePosixPath(name).parents if d != PurePosixPath('.')}
    seen = set()
    with zipfile.ZipFile(path) as archive:
        if archive.comment != comment:
            raise ValueError(f'Unexpected reference in {path.name}')
        for item in archive.infolist():
            name = item.filename
            if name in seen:
                raise ValueError(f'Duplicate member {name}')
            seen.add(name)
            mode = stat.S_IFMT(item.external_attr >> 16)
            if name != item.orig_filename or mode not in (0, stat.S_IFDIR if item.is_dir() else stat.S_IFREG):
                raise ValueError(f'Expected a regular member at {name}')
            if item.is_dir() and name in directories:
                continue
            if name not in expected:
                raise ValueError(f'Unexpected member in {path.name} at {name}')
            size, checksum = expected[name]
            if item.file_size != size or hashlib.sha256(archive.read(item)).digest() != checksum:
                raise ValueError(f'Different member bytes in {path.name} at {name}')
    if not expected.keys() <= seen:
        raise ValueError(f'Missing member in {path.name} at {min(expected.keys() - seen)}')


def check(root, commit):
    expected = expected_files(root/'source', commit)
    check_zip(root/'php-stdnum.zip', expected, commit.encode())
    check_zip(root/'composer-dist.zip', expected, b'')
    return len(expected)


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('release_dir', type=Path)
    parser.add_argument('commit')
    args = parser.parse_args()
    try:
        count = check(args.release_dir, args.commit)
    except (OSError, ValueError, zipfile.BadZipFile, subprocess.CalledProcessError) as error:
        raise SystemExit(str(error)) from error
    print(f'Both ZIPs contain exactly {count} approved files at {args.commit}')
