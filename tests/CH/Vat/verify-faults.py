#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Prove Swiss VAT native and Faker assertions in a disposable physical copy.

Usage: python3 tests/CH/Vat/verify-faults.py OUTPUT [--php=PHP]
       [--vendor=COMPATIBLE_VENDOR]

Only the disposable source is changed. Each fault is read back, must produce
actual assertion failures with complete positive test populations, and is restored
byte-for-byte before the complete native/Faker population is run again.
"""
import argparse
import hashlib
import json
import os
from pathlib import Path
import shutil
import subprocess
import xml.etree.ElementTree as ET


def require(condition, message):
    if not condition:
        raise RuntimeError(message)


parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('output', type=Path)
parser.add_argument('--php', default=shutil.which('php8.5') or 'php')
parser.add_argument('--vendor', type=Path)
args = parser.parse_args()
repo = Path(__file__).resolve().parents[3]
out = args.output.resolve()
require(out != repo and repo not in out.parents, 'Output must be outside the repository.')
out.mkdir(parents=True, exist_ok=False)
tree = out / 'physical'
shutil.copytree(repo, tree, ignore=shutil.ignore_patterns(
    '.git', 'vendor', 'build', 'var', '.phpunit.cache', '.pest', '__pycache__'))
vendor = (args.vendor or repo / 'vendor').resolve()
shutil.copytree(vendor, tree / 'vendor', symlinks=False, copy_function=os.link)
env = os.environ.copy()
runtime = out / 'runtime'
runtime.mkdir()
php = Path(shutil.which(args.php) or args.php).resolve()
(runtime / 'php').symlink_to(php)
env['PATH'] = str(runtime) + os.pathsep + env['PATH']
paths = ['src/CH/Vat.php', 'src/CH/Internal/UidCheckDigit.php', 'src/CH/InvalidVatException.php']
own = json.loads(subprocess.check_output([
    str(php), '-r', 'require "vendor/autoload.php"; echo json_encode(array_map('
    'fn($c)=>(new ReflectionClass($c))->getFileName(),'
    '[Stdnum\\CH\\Vat::class,Stdnum\\CH\\Internal\\UidCheckDigit::class,'
    'Stdnum\\CH\\InvalidVatException::class]));'
], cwd=tree, env=env, text=True))
require(own == [str(tree / path) for path in paths], 'Source-path independence failed: ' + repr(own))


def run(label, *, red=False, selection=None, expected_names=None):
    junit = out / (label + '.xml')
    command = [str(php), 'vendor/bin/pest', 'tests/CH/Vat', '--parallel', '--processes=28',
               '--log-junit=' + str(junit)]
    if selection:
        command.append('--filter=' + selection)
    with (out / (label + '.log')).open('wb') as log:
        child = subprocess.run(command, cwd=tree, env=env, stdout=log, stderr=subprocess.STDOUT)
    require(junit.is_file(), label + ': no complete JUnit output')
    cases = ET.parse(junit).getroot().findall('.//testcase')
    names = sorted(case.get('name') for case in cases)
    counts = dict(tests=len(cases), assertions=sum(int(c.get('assertions', 0)) for c in cases),
                  failures=sum(len(c.findall('failure')) for c in cases),
                  errors=sum(len(c.findall('error')) for c in cases),
                  skipped=sum(len(c.findall('skipped')) for c in cases))
    require(counts['tests'] > 0 and counts['assertions'] > 0, label + ': empty population ' + repr(counts))
    require(counts['errors'] == counts['skipped'] == 0, label + ': bootstrap error or skip ' + repr(counts))
    if selection is None:
        require(counts['tests'] == 132, label + ': incomplete complete population ' + repr(counts))
    if expected_names is not None:
        require(names == expected_names, label + ': selected population changed')
    if red:
        require(child.returncode != 0 and counts['failures'] > 0, label + ': fault did not discriminate ' + repr(counts))
    else:
        require(child.returncode == 0 and counts['failures'] == 0, label + ': restored run failed ' + repr(counts))
    return dict(exit=child.returncode, **counts), names


vat, checksum, exception = paths
equation = 'retains independently frozen UID scalar products'
grammar = 'pins Swiss VAT reason identity'
presentations = 'normalizes official Swiss VAT tax languages'
faker = 'constructs 2000 marked Swiss VAT specimens'
faults = [
    ('missing-marker-accepted', vat, br'/\ACHE([0-9]*) ?(?:MWST|TVA|IVA)\z/D',
     br'/\ACHE([0-9]*) ?(?:MWST|TVA|IVA)?\z/D', grammar, 1),
    ('english-VAT-accepted', vat, b'MWST|TVA|IVA', b'MWST|TVA|IVA|VAT', grammar, 3),
    ('wrong-numeric-control', checksum, b'[5, 4, 3, 2, 7, 6, 5, 4]',
     b'[6, 4, 3, 2, 7, 6, 5, 4]', equation, 1),
    ('zero-residue-wrong-control', checksum, b'0 => 0', b'0 => 1', equation, 1),
    ('unusable-residue-accepted', checksum, b'1 => null', b'1 => 0', equation, 1),
    ('broken-grouping-accepted', vat, b'if (strlen($digits) === 9 && (',
     b'if (false && strlen($digits) === 9 && (', grammar, 1),
    ('canonical-french-language-retained', vat, b"$this->value = 'CHE'.$digits.'MWST';",
     b"$this->value = 'CHE'.$digits.(str_ends_with(strtoupper($normalized), 'TVA') ? 'TVA' : 'MWST');", presentations, 1),
    ('leading-zeros-lost', vat, b"$this->value = 'CHE'.$digits.'MWST';",
     b"$this->value = 'CHE'.(string) (int) $digits.'MWST';", presentations, 1),
    ('mask-exposes-extra-digit', vat, b'Mask::window($this->value, 4, 7)',
     b'Mask::window($this->value, 4, 6)', presentations, 1),
    ('original-bound-bypassed', vat, b'if (InputBound::exceeds($value))',
     b'if (false && InputBound::exceeds($value))', 'bounds original Swiss VAT input', 1),
    ('wrong-numeric-width-reason', vat, b'throw InvalidVatException::invalidLength($normalized);',
     b'throw InvalidVatException::invalidFormat($normalized);', grammar, 1),
    ('original-input-not-retained', vat, b'throw $e->forInput($value);', b'throw $e;', grammar, 1),
    ('parse-input-unmarked', vat, br'public static function parse(#[\SensitiveParameter] string $value)',
     b'public static function parse(string $value)', 'keeps marked Swiss VAT input out of captured library trace arguments', 1),
    ('unsafe-exception-input-message', exception,
     b"'Swiss VAT identifier has an invalid marked format.'",
     b"'Swiss VAT identifier has an invalid marked format.'.$value", grammar, 1),
    ('Faker-seed-shifted', vat, b'Uid::fake(seed: $seed, now: $now)',
     b'Uid::fake(seed: $seed === null ? null : $seed + 1, now: $now)', faker, 1),
    ('Faker-extra-global-draw', vat, b'return new static(Uid::fake',
     b'mt_rand();\n        return new static(Uid::fake', 'preserves exactly the UID seeded and omitted-seed global RNG effects', 1),
    ('Faker-inspects-clock', vat, b'return new static(Uid::fake',
     b'$now?->format("Y");\n        return new static(Uid::fake', 'does not inspect a supplied ignored Swiss VAT reference clock', 1),
    ('coupled-Faker-validator-wrong-equation', checksum, b'[5, 4, 3, 2, 7, 6, 5, 4]',
     b'[4, 5, 6, 7, 2, 3, 4, 5]', faker, 1),
]
originals = {path: (tree / path).read_bytes() for path in paths}
control, names = run('control')
results = []
for label, relative, before, after, selection, occurrences in faults:
    original = originals[relative]
    require(original.count(before) == occurrences, label + ': source anchor changed')
    expected_names = sorted(name for name in names if selection in name)
    require(bool(expected_names), label + ': missing selected independent test')
    changed = original.replace(before, after)
    require(changed != original, label + ': mutation absent')
    target = tree / relative
    try:
        target.write_bytes(changed)
        require(target.read_bytes() == changed, label + ': applied readback differs')
        failed, _ = run(label + '-red', red=True, selection=selection, expected_names=expected_names)
    finally:
        target.write_bytes(original)
    require(target.read_bytes() == original, label + ': exact restoration failed')
    restored, _ = run(label + '-restored-green', expected_names=names)
    row = dict(fault=label, file=relative, applied_sha256=hashlib.sha256(changed).hexdigest(),
               restored_sha256=hashlib.sha256(original).hexdigest(), read_back=True,
               exact_restoration=True, failed=failed, restored=restored)
    results.append(row)
    print(json.dumps(row), flush=True)
require(all((tree / path).read_bytes() == original for path, original in originals.items()),
        'Final physical source differs from the original bytes')
(out / 'results.json').write_text(json.dumps(dict(
    php=str(php), own_source_paths=own, control=control, faults=results), indent=2) + '\n')
