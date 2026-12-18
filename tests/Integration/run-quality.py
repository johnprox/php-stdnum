#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Run the existing complete local quality gates with bounded ephemeral output.

Use one workspace per PHP runtime. --install-dev resolves an isolated compatible
development graph; otherwise the exact installed repository graph is qualified.
No mutation, host, publication or unrelated identifier campaign is started here.
"""
import argparse
import json
import os
from pathlib import Path
import shutil
import subprocess
import sys
import xml.etree.ElementTree as ET

sys.dont_write_bytecode = True
sys.path.insert(0, str(Path(__file__).resolve().parent))
from verification_storage import Workspace, checked_run, digest, runtime_identity, signature, source_identity

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--php', required=True)
    parser.add_argument('--work-dir', type=Path, required=True)
    parser.add_argument('--install-dev', action='store_true')
    parser.add_argument('--postal-oracle', type=Path, help='Pinned python-stdnum archive for postal fixture replay (default: shared public-oracles cache)')
    parser.add_argument('--reuse-python', type=Path, required=True)
    parser.add_argument('--repository-url', help='Explicit local qualified dependency transport; no change to package requirements')
    args = parser.parse_args()
    source = Path(__file__).resolve().parents[2]
    php = shutil.which(args.php)
    if php is None:
        parser.error('The exact PHP executable is required')
    workspace = Workspace(source, args.work_dir)
    environment = workspace.environment()
    environment['PYTHONDONTWRITEBYTECODE'] = '1'
    shim = workspace.work / 'php-bin'
    shim.mkdir()
    (shim / 'php').symlink_to(php)
    environment['PATH'] = str(shim) + os.pathsep + environment.get('PATH', '')
    environment['COMPOSER_ROOT_VERSION'] = 'dev-main'
    environment['COMPOSER_HOME'] = str(workspace.work / 'composer-home')
    environment['COMPOSER_AUTH'] = '{}'
    before_source = source_identity(source)
    before = signature(before_source)
    cwd = source
    records = []

    def run(argv, name, env=None):
        output = checked_run(argv, cwd, env or environment, workspace.work / (name + '.log'))
        records.append({'name': name, 'argv': [str(x) for x in argv],
                        'status': json.loads((workspace.work / (name + '.log.status.json')).read_text())})
        return output

    composer = shutil.which('composer')
    if not composer:
        parser.error('Composer is required')
    if args.install_dev:
        workspace.snapshot()
        cwd = workspace.work / 'package'
        if args.repository_url:
            manifest = json.loads((cwd / 'composer.json').read_text())
            from composer_mirror import configure_repository
            manifest.setdefault('repositories', [])
            configure_repository(manifest, args.repository_url)
            (cwd / 'composer.json').write_text(json.dumps(manifest, indent=4) + '\n')
        if args.repository_url:
            environment.pop('COMPOSER_DISABLE_NETWORK', None)
        # Download caches are shared; dependency installations and autoloaders are isolated.
        run([php, composer, 'update', '--prefer-dist', '--no-progress', '--no-interaction', '--no-scripts'], 'install-dev')
    lock_before = digest(cwd / 'composer.lock')
    installed_before = digest(cwd / 'vendor/composer/installed.json')
    lock = json.loads((cwd / 'composer.lock').read_text())
    expected = {p['name']: (p['version'], p.get('source', {}).get('reference')) for p in lock['packages'] + lock['packages-dev']}
    installed = json.loads((cwd / 'vendor/composer/installed.json').read_text())['packages']
    actual = {p['name']: (p['version'], p.get('source', {}).get('reference')) for p in installed}
    if expected != actual:
        raise RuntimeError('Installed versions/references differ from the exact lock')
    runtime = runtime_identity(php, environment)
    run([php, composer, 'validate', '--strict'], 'composer-strict')
    run([php, composer, 'check-platform-reqs'], 'platform')
    audit_environment = dict(environment)
    audit_environment.pop('COMPOSER_DISABLE_NETWORK', None)
    audit = json.loads(run([php, composer, 'audit', '--locked', '--format=json'], 'audit', audit_environment))
    if audit.get('advisories') or audit.get('abandoned'):
        raise RuntimeError('Core quality graph has security advisories or abandoned dependencies')
    reflection = r'''require 'vendor/autoload.php'; $files=[];foreach(Stdnum\Registry\Registry::all() as $e){$p=realpath((new ReflectionClass($e['class']))->getFileName());if(!str_starts_with($p,realpath('src').'/'))throw new RuntimeException('Foreign executed source');$files[$e['id']]=['path'=>$p,'sha256'=>hash_file('sha256',$p)];}echo json_encode($files,JSON_THROW_ON_ERROR);'''
    executed = json.loads(run([php, '-r', reflection], 'executed-source'))
    registered = len(executed)
    for name in ['check-doctrine-types', 'check-translations', 'check-inventory', 'check-provenance', 'check-faker-quality', 'check-iban-profiles']:
        run([php, composer, name], name)
    run(['python3', 'tests/Integration/test_translations.py'], 'translation-corruption')
    run(['python3', 'bin/generate-nace.py'], 'nace-catalog-drift')
    run(['python3', 'bin/generate-caen.py', '--php', php], 'caen-catalog-and-domain')
    run(['python3', 'bin/generate-naics.py'], 'naics-catalog-drift')
    run([php, 'tests/US/Naics2022/verify-domain.php'], 'naics-domain')
    run(['python3', 'bin/generate-gs1.py', '--check'], 'gs1-dictionary-drift')
    manifest = cwd / 'resources/registry/manifest.generated.php'
    manifest_before = manifest.read_bytes()
    run([php, 'bin/generate-manifest'], 'manifest-drift')
    if manifest.read_bytes() != manifest_before:
        raise RuntimeError('Registry manifest drift')
    # These are the existing deterministic independent fixture builders, without
    # download/observed-source paths or any execution of external library code.
    oracle_cache = Path(environment['STDNUM_VERIFY_ROOT']) / 'cache/public-oracles'
    run(['python3', 'tests/Oracle/build-py-js-coverage.py', '--cache=' + str(oracle_cache), '--download', '--check', '--php=' + php], 'pinned-mapping')
    builders = [p for p in cwd.glob('tests/**/build-*.py')
                if p.name not in {'build-observed-books.py', 'build-observed-publications.py', 'build-observed-product.py',
                                  'build-observed-recordings.py', 'build-observed-works.py', 'build-graphic-table.py',
                                  'build-faker-keyset.py', 'build-fixtures.py', 'build-prefix-table.py',
                                  'build-py-js-coverage.py'}
                and 'add_argument' in p.read_text() and '--check' in p.read_text()]
    for index, path in enumerate(sorted(builders)):
        command = ['python3', str(path), '--check']
        if path.name == 'build-native-fault-inputs.py':
            command.extend(['--php', php])
        if path.name == 'build-postal-routing-fixtures.py':
            archive = args.postal_oracle or oracle_cache / 'python.tar.gz'
            command.extend(['--python-archive', str(archive.resolve(strict=True))])
        run(command, 'builder-' + str(index))
    run(['python3', 'tests/Global/Doi/build-graphic-table.py', '--download', '--check'], 'doi-graphic-drift')
    for index, path in enumerate(sorted(cwd.glob('tests/Oracle/build-*.php'))):
        run([php, str(path), '--check'], 'php-builder-' + str(index))
    # Independent numeric reader; no Faker-to-validator roundtrip substitutes for it.
    for surface in ['native', 'runtime']:
        run([php, 'tests/Global/RfCreditorReference/verify-standalone.php', str(cwd), surface], 'rf-independent-' + surface)
    for name in ['stan', 'stan:adapters', 'lint']:
        run([php, composer, name], name.replace(':', '-'))
    run([str(args.reuse_python.absolute()), '-m', 'reuse', 'lint'], 'reuse')
    run([php, 'vendor/bin/pest', '--parallel', '--processes=28',
         '--cache-directory=' + str(workspace.work / 'phpunit-cache'),
         '--log-junit=' + str(workspace.work / 'suite.xml')], 'pest')
    suites = ET.parse(workspace.work / 'suite.xml').getroot().findall('testsuite')
    counts = {key: sum(int(s.get(key, '0')) for s in suites) for key in ['tests', 'assertions', 'failures', 'errors', 'skipped']}
    if counts['tests'] <= 0 or counts['assertions'] <= 0 or any(counts[k] for k in ['failures', 'errors', 'skipped']):
        raise RuntimeError('Incomplete or failing complete suite')
    run([php, 'bin/reality-check'], 'offline-reality')
    after_source = source_identity(source)
    changed = {name: {'before': before_source.get(name), 'after': after_source.get(name)}
               for name in before_source.keys() | after_source.keys() if before_source.get(name) != after_source.get(name)}
    if changed or lock_before != digest(cwd / 'composer.lock') or installed_before != digest(cwd / 'vendor/composer/installed.json'):
        raise RuntimeError('Measured source or dependencies changed')
    result = {'passed': True, 'php': runtime, 'source_identity': before, 'executed': executed,
              'registered': registered, 'counts': counts, 'commands': records,
              'composer_lock_sha256': lock_before, 'installed_metadata_sha256': installed_before,
              'dependency_versions': actual, 'isolated_dev_graph': args.install_dev,
              'cwd': str(cwd), 'final_source_identity': signature(after_source)}
    (workspace.work / 'result.json').write_text(json.dumps(result, indent=2) + '\n')
    workspace.complete_external({'passed': True, 'scope': 'existing complete PHP quality gates',
                                 'registered': registered, 'counts': counts, 'commands': len(records)}, cwd / 'composer.lock')
    workspace.close()
    print(json.dumps({'php': runtime['runtime'][0], 'counts': counts, 'commands': len(records), 'passed': True}))


if __name__ == '__main__':
    main()
