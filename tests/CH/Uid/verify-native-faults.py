#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Prove UID native/Faker assertions discriminate in an independent physical tree.

Usage: python3 tests/CH/Uid/verify-native-faults.py OUTPUT [--php=PHP]
       [--vendor=COMPATIBLE_VENDOR]

No authority request is made. Only disposable source bytes are changed, read back,
assertion-tested, restored exactly, and followed by the complete GREEN population.
"""
import argparse
import hashlib
import json
import os
from pathlib import Path
import shutil
import subprocess
import xml.etree.ElementTree as ET

parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('output', type=Path)
parser.add_argument('--php', default=shutil.which('php8.5') or 'php')
parser.add_argument('--vendor', type=Path)
args = parser.parse_args()
repo = Path(__file__).resolve().parents[3]
out = args.output.resolve()
if out == repo or repo in out.parents:
    raise RuntimeError('Use a new output directory outside the repository.')
out.mkdir(parents=True, exist_ok=False)
tree = out / 'physical'
shutil.copytree(repo, tree, ignore=shutil.ignore_patterns(
    '.git', 'vendor', 'build', 'var', '.phpunit.cache', '.pest', '__pycache__'))
vendor = (args.vendor or repo / 'vendor').resolve()
shutil.copytree(vendor, tree / 'vendor', symlinks=False, copy_function=os.link)
env = os.environ.copy()
runtime = out / 'runtime'
runtime.mkdir()
(runtime / 'php').symlink_to(Path(shutil.which(args.php) or args.php).resolve())
env['PATH'] = str(runtime) + os.pathsep + env['PATH']
paths = ['src/CH/Uid.php', 'src/CH/Internal/UidCheckDigit.php', 'src/CH/Internal/UidFaker.php']
own = json.loads(subprocess.check_output([
    args.php, '-r', 'require "vendor/autoload.php"; echo json_encode(array_map('
    'fn($c)=>(new ReflectionClass($c))->getFileName(),'
    '[Stdnum\\CH\\Uid::class,Stdnum\\CH\\Internal\\UidCheckDigit::class,'
    'Stdnum\\CH\\Internal\\UidFaker::class]));'
], cwd=tree, env=env, text=True))
assert own == [str(tree / path) for path in paths], own


def run(label, *, red=False, selection=None, expected_names=None,
        test_path='tests/CH/Uid', expected_total=117):
    junit = out / (label + '.xml')
    command = [args.php, 'vendor/bin/pest', test_path, '--parallel', '--processes=28',
               '--log-junit=' + str(junit)]
    if selection:
        command.append('--filter=' + selection)
    with (out / (label + '.log')).open('wb') as log:
        process = subprocess.run(command, cwd=tree, env=env, stdout=log, stderr=subprocess.STDOUT)
    cases = ET.parse(junit).getroot().findall('.//testcase')
    names = sorted(case.get('name') for case in cases)
    counts = dict(tests=len(cases), assertions=sum(int(c.get('assertions', 0)) for c in cases),
                  failures=sum(len(c.findall('failure')) for c in cases),
                  errors=sum(len(c.findall('error')) for c in cases),
                  skipped=sum(len(c.findall('skipped')) for c in cases))
    assert counts['tests'] > 0 and counts['assertions'] > 0, (label, counts)
    assert counts['errors'] == counts['skipped'] == 0, (label, counts)
    if selection is None:
        assert counts['tests'] == expected_total, (label, counts)
    if expected_names is not None:
        assert names == expected_names, (label, names, expected_names)
    assert (process.returncode != 0 and counts['failures'] > 0) if red else (
        process.returncode == 0 and counts['failures'] == 0), (label, counts)
    return dict(exit=process.returncode, **counts), names


uid, checksum, faker = paths
equation = 'matches all independent source scalar products'
grammar = 'uses the frozen UID grammar'
presentations = 'preserves the CHE marked value'
sweep = 'constructs 2000 UID specimens'
faults = [
    ('wrong-first-weight', checksum, b'[5, 4, 3, 2, 7, 6, 5, 4]', b'[6, 4, 3, 2, 7, 6, 5, 4]', equation),
    ('reversed-weights', checksum, b'[5, 4, 3, 2, 7, 6, 5, 4]', b'[4, 5, 6, 7, 2, 3, 4, 5]', equation),
    ('zero-residue-wrong-control', checksum, b'0 => 0', b'0 => 1', equation),
    ('unusable-residue-one-accepted', checksum, b'1 => null', b'1 => 0', equation),
    ('arbitrary-ADM-prefix', uid, b'/\\A[Cc][Hh][Ee]([0-9]*)\\z/', b'/\\A(?:[Cc][Hh][Ee]|ADM)([0-9]*)\\z/', grammar),
    ('broken-grouping-accepted', uid, b'if (strlen($digits) === 9 && (', b'if (false && strlen($digits) === 9 && (', grammar),
    ('wrong-length-reason', uid, b'throw InvalidUidException::invalidLength($normalized);', b'throw InvalidUidException::invalidFormat($normalized);', grammar),
    ('original-bound-bypassed', uid, b'if (InputBound::exceeds($value))', b'if (false && InputBound::exceeds($value))', 'applies the 128 byte bound'),
    ('leading-zeros-lost', uid, b"$this->value = 'CHE'.$digits;", b"$this->value = 'CHE'.(string) (int) $digits;", presentations),
    ('native-mask-exposes-digit', uid, b'Mask::window($this->value, 4, 7)', b'Mask::window($this->value, 4, 6)', presentations),
    ('original-input-not-retained', uid, b'throw $e->forInput($value);', b'throw $e;', grammar),
    ('Faker-zero-leading-prefix', faker, b'nextInt(1_000_000, 9_999_999)', b'nextInt(0, 9_999_999)', sweep),
    ('Faker-unusable-candidate-retained', faker, b'if ($check !== null)', b'if (true)', sweep),
    ('coupled-Faker-validator-wrong-equation', checksum, b'[5, 4, 3, 2, 7, 6, 5, 4]', b'[4, 5, 6, 7, 2, 3, 4, 5]', sweep),
    ('Faker-extra-global-draw', uid, b'return new static(UidFaker::build', b'mt_rand();\n        return new static(UidFaker::build', 'consumes exactly the established global seed draw'),
    ('Faker-inspects-clock', uid, b'return new static(UidFaker::build', b'$now?->format("Y");\n        return new static(UidFaker::build', 'does not inspect a supplied UID reference clock'),
]
originals = {path: (tree / path).read_bytes() for path in paths}
control, all_names = run('control')
results = []
for label, path, before, after, selection in faults:
    original = originals[path]
    assert original.count(before) == 1, (label, original.count(before))
    expected_names = sorted(name for name in all_names if selection in name)
    assert expected_names, (label, selection)
    changed = original.replace(before, after, 1)
    assert changed != original
    target = tree / path
    try:
        target.write_bytes(changed)
        assert target.read_bytes() == changed
        failed, _ = run(label + '-fault', red=True, selection=selection, expected_names=expected_names)
    finally:
        target.write_bytes(original)
    assert target.read_bytes() == original
    restored, _ = run(label + '-restored', expected_names=all_names)
    row = dict(fault=label, file=path, applied_sha256=hashlib.sha256(changed).hexdigest(),
               restored_sha256=hashlib.sha256(original).hexdigest(), read_back=True,
               exact_restoration=True, failed=failed, restored=restored)
    results.append(row)
    print(json.dumps(row), flush=True)
trace_test = 'tests/Contract/ExceptionTraceSurveyTest.php'
trace_control, trace_names = run('trace-control', test_path=trace_test, expected_total=11)
trace_selection = 'keeps the input out of the trace when a data file of the library is damaged'
trace_expected = sorted(name for name in trace_names if trace_selection in name)
assert len(trace_expected) == 1
trace_results = []
for relative in ['src/Stdnum.php', 'src/Detection/Detector.php']:
    path = tree / relative
    original = path.read_bytes()
    before = br'#[\SensitiveParameter] Scope $scope'
    assert original.count(before) == 1, relative
    changed = original.replace(before, b'Scope $scope', 1)
    label = 'unmarked-scope-' + Path(relative).stem
    try:
        path.write_bytes(changed)
        assert path.read_bytes() == changed and changed != original
        failed, _ = run(label + '-fault', red=True, selection=trace_selection,
                        expected_names=trace_expected, test_path=trace_test)
    finally:
        path.write_bytes(original)
    assert path.read_bytes() == original
    restored, _ = run(label + '-restored', test_path=trace_test,
                      expected_total=len(trace_names), expected_names=trace_names)
    row = dict(fault=label, file=relative, applied_sha256=hashlib.sha256(changed).hexdigest(),
               restored_sha256=hashlib.sha256(original).hexdigest(), read_back=True,
               exact_restoration=True, failed=failed, restored=restored)
    trace_results.append(row)
    print(json.dumps(row), flush=True)
(out / 'results.json').write_text(json.dumps(dict(
    php=args.php, own_source_paths=own, control=control, faults=results,
    trace_control=trace_control, trace_faults=trace_results), indent=2) + '\n')
