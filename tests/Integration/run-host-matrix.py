#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Run the supported release application graphs and three no-dev consumers.

Every graph uses the existing storage-managed fixture runner. Dependencies and
raw receipts are disposable execution data; this file is the reproducible graph
definition. Composer downloads default to the qualified shared cache with network
disabled; actual installed-lock audits still query Packagist.
"""
from pathlib import Path
from contextlib import contextmanager
from concurrent.futures import ThreadPoolExecutor, as_completed
from operator import itemgetter
import argparse
import json
import os
import shutil
import sys
import threading
import time

sys.path.insert(0, str(Path(__file__).resolve().parent))
from verification_storage import Workspace, checked_run, digest, source_identity, MIB
from host_source_bridge import qualify_tool_changes


def qualify_audit(audit):
    if (not audit['installed_matches_lock'] or audit['exit'] != 0 or audit['abandoned']
            or audit['advisory_count'] or audit['advisories'] or audit['ignored_advisories']):
        raise RuntimeError('Release qualification requires a clean audit of the installed graph')


def qualify_core_audit(output):
    audit = json.loads(output)
    if (not isinstance(audit, dict) or audit.get('advisories') not in ([], {})
            or audit.get('abandoned') or audit.get('ignored-advisories') or audit.get('filter')):
        raise RuntimeError('The production graph needs a complete, unfiltered and clean audit')


def installed_lock(work):
    """Require equality of every installed version and source/dist reference."""
    lock = json.loads((work/'composer.lock').read_bytes())
    installed = json.loads((work/'vendor/composer/installed.json').read_bytes())['packages']

    def versions(packages):
        rows = {p['name']: (p['version'], p.get('source', {}).get('reference'),
                            p.get('dist', {}).get('reference')) for p in packages}
        if len(rows) != len(packages):
            raise RuntimeError('Duplicate package in graph identity')
        return rows

    if versions(installed) != versions(lock['packages'] + lock['packages-dev']):
        raise RuntimeError('The installed graph differs from its own lock')
    return digest(work/'composer.lock')


def graphs():
    rows = []

    def add(name, kind, php, *arguments):
        rows.append({'name': name, 'kind': kind, 'php': php, 'arguments': list(arguments)})

    for major, version, runtimes in [('12', '12.77.0', ['8.3', '8.4', '8.5']),
                                     ('13', '13.46.0', ['8.3', '8.4', '8.5', '8.6'])]:
        for php in runtimes:
            add(f'laravel{major}-php{php}-current', 'laravel', php,
                '--framework='+major, '--framework-version='+version)
    add('laravel13-faker-php8.4', 'laravel', '8.4', '--framework=13', '--fakerphp=1.24.1')
    for version, runtimes in [('6.4', ['8.3', '8.4', '8.5']),
                              ('7.4', ['8.3', '8.4', '8.5']), ('8.1', ['8.4', '8.5']),
                              ('8.2', ['8.4'])]:
        for php in runtimes:
            add(f'current{version}-php{php}', 'symfony', php, '--symfony='+version,
                '--with-forms', '--with-serializer', *(['--phpunit'] if version == '6.4' else []))
    for version, php in [('6.4', '8.3'), ('7.4', '8.3'), ('8.1', '8.4')]:
        add(f'minimal{version}-php{php}', 'symfony', php, '--symfony='+version,
            '--without-translation', *(['--phpunit'] if version == '6.4' else []))
    add('no-validator74-php8.3', 'symfony', '8.3', '--symfony=7.4', '--installation-only', '--without-validator', '--without-translation')
    add('serializer-no-validator81-php8.4', 'symfony', '8.4', '--symfony=8.1',
        '--installation-only', '--without-validator', '--without-translation', '--with-serializer')
    bundles = [
        ('2', '3.10', '6.4', '8.3'), ('2', '3.10', '6.4', '8.5'),
        ('2', '3.10', '7.4', '8.3'), ('2', '3.10', '7.4', '8.4'),
        ('2', '4.5', '7.4', '8.3'), ('2', '4.5', '7.4', '8.4'), ('2', '4.5', '7.4', '8.5'),
        ('3', '4.5', '6.4', '8.4'), ('3', '4.5', '7.4', '8.4'), ('3', '4.5', '7.4', '8.5'),
        ('3', '4.5', '8.1', '8.4'), ('3', '4.5', '8.1', '8.5'),
    ]
    for bundle, dbal, symfony, php in bundles:
        name = f'bundle{bundle}-dbal{dbal[0]}-sf{symfony.replace(".", "")}-php{php.replace(".", "")}'
        add(name, 'doctrine', php, '--bundle='+bundle, '--dbal='+dbal, '--symfony='+symfony,
            *(['--phpunit'] if symfony == '6.4' else []))
    add('bundle3-dbal4.6-sf82-php84', 'doctrine', '8.4', '--dbal=4.6', '--bundle=3', '--symfony=8.2')
    for dbal in ['3.10', '4.5']:
        for php in ['8.3', '8.4', '8.5']:
            add(f'dbal{dbal[0]}-php{php.replace(".", "")}', 'doctrine', php, '--dbal='+dbal, '--dbal-only')
    for database in ['mariadb', 'pg']:
        for dbal in ['3.10', '4.5']:
            add(f'external-{database}-dbal{dbal[0]}', 'doctrine', '8.3', '--dbal='+dbal, '--database='+database)
    add('minimum-bundle2', 'doctrine', '8.3', '--dbal=3.10', '--bundle=2', '--symfony=7.4',
        '--bundle-version=2.18.0', '--orm-version=3.7.0', '--with-package=doctrine/dbal:3.10.0')
    add('minimum-bundle3', 'doctrine', '8.4', '--dbal=4.5', '--bundle=3', '--symfony=7.4',
        '--bundle-version=3.3.0', '--orm-version=3.7.0', '--with-package=doctrine/dbal:4.5.0')
    add('minimum-dbal3', 'doctrine', '8.3', '--dbal=3.10', '--dbal-only', '--with-package=doctrine/dbal:3.10.0')
    add('minimum-orm3', 'doctrine', '8.3', '--dbal=3.10', '--orm-version=3.7.0', '--with-package=doctrine/dbal:3.10.0')
    add('orm3-dbal3-php83', 'doctrine', '8.3', '--dbal=3.10')
    add('orm3-dbal4-php85', 'doctrine', '8.5', '--dbal=4.5')
    expected = {'laravel': 8, 'symfony': 14, 'doctrine': 29}
    if len({r['name'] for r in rows}) != sum(expected.values()) or {k: sum(r['kind'] == k for r in rows) for k in expected} != expected:
        raise RuntimeError('The supported release graph definition is incomplete or duplicated')
    return rows


def qualify_population(selected, measured):
    by_name = itemgetter('name')
    if sorted(measured, key=by_name) != sorted(selected, key=by_name):
        raise RuntimeError('The measured graph population differs from the selection')


def run_graph_isolated(row, run_graph, database_locks):
    """Serialize hosts sharing one private database; other graphs remain parallel."""
    database = next((part.split('=', 1)[1] for part in row['arguments']
                     if part.startswith('--database=')), None)
    if database is None:
        return run_graph(row)
    with database_locks[database]:
        return run_graph(row)


class PrivateDatabases:
    """Own Unix-socket-only databases; stop only a process with our exact datadir."""
    start_timeout = 30
    drain_timeout = 120
    cancel_timeout = 12

    def __init__(self, work, environment, pg_bin):
        self.work, self.pg_bin = work, Path(pg_bin)
        # Keep the server monitors independent of the growing application trees.
        # The launcher checks the aggregate while running hosts and at final seal.
        self.env = dict(environment, STDNUM_VERIFY_WORKSPACE=str(work))
        self.pg_data = work/'postgres'; self.pg_socket = work/'p'
        self.maria_data = work/'mariadb'; self.maria_socket = work/'m.sock'
        self.servers = {}; self.configs = {}; self.started = []
        self.owners = {}
        self.cancel = {}

    def run(self, argv, label, *, supervise=None, deadline=None):
        if supervise is None:
            if deadline is None:
                deadline = time.monotonic()+60

            def supervise(pid):
                if time.monotonic() >= deadline:
                    raise RuntimeError('Private database command timed out: '+label)

        return checked_run([str(v) for v in argv], self.work, self.env, self.work/(label+'.log'), supervise=supervise)

    @staticmethod
    def identity(pid):
        # Linux /proc stat field 22, following a possibly parenthesized comm.
        return pid, (Path('/proc')/str(pid)/'stat').read_bytes().rsplit(b')', 1)[1].split()[19]

    def own_pid(self, pid_file, datadir):
        pid = int(pid_file.read_text().splitlines()[0])
        proc = Path('/proc')/str(pid)
        if self.owners.get(datadir) != self.identity(pid) or proc.stat().st_uid != os.getuid():
            raise RuntimeError('Database PID ownership mismatch; refusing shutdown')
        arguments = (proc/'cmdline').read_bytes().split(b'\0')
        expected = str(datadir).encode()
        if not (expected in arguments or b'--datadir='+expected in arguments):
            raise RuntimeError('Database datadir ownership mismatch; refusing shutdown')
        return pid

    def launch(self, name, command, ready_command, pid_file, datadir):
        errors = []
        cancel = self.cancel[name] = threading.Event()

        def supervise(pid):
            if datadir not in self.owners:
                self.owners[datadir] = self.identity(pid)
            if cancel.is_set():
                raise RuntimeError('Cancelled private database: '+name)

        def serve():
            try: self.run(command, name+'-server', supervise=supervise)
            except BaseException as error: errors.append(str(error))

        thread = threading.Thread(target=serve, daemon=True)
        self.servers[name] = (thread, errors)
        self.started.append(name)
        deadline = time.monotonic()+self.start_timeout
        last_error = ''
        try:
            thread.start()
            while True:
                if errors or not thread.is_alive() or time.monotonic() >= deadline:
                    reason = '; '.join(errors) or last_error or ('startup timed out' if thread.is_alive() else 'server exited')
                    raise RuntimeError(f'Private database did not become ready: {name} {reason}')
                if datadir in self.owners and pid_file.exists():
                    self.own_pid(pid_file, datadir)
                    try:
                        self.run(ready_command, name+'-ready', deadline=deadline)
                        if thread.is_alive() and time.monotonic() < deadline:
                            return
                    except RuntimeError as error:
                        last_error = str(error)
                time.sleep(.25)
        except BaseException:
            # No trustworthy PID file is needed to cancel our own Popen.
            cancel.set()
            if thread.is_alive():
                thread.join(self.cancel_timeout)
            raise

    def start(self, selected):
        socket_files = {'pg': self.pg_socket/'.s.PGSQL.55439', 'mariadb': self.maria_socket}
        if any(len(os.fsencode(socket_files[name])) > 107 for name in selected):
            raise RuntimeError('Use a shorter managed work path for private Unix sockets (107-byte platform limit)')
        self.work.mkdir()
        if 'pg' in selected:
            self.pg_socket.mkdir()
            self.run([self.pg_bin/'initdb', '-D', self.pg_data, '-A', 'trust', '-U', 'stdnum'], 'pg-init')
            self.launch('pg', [self.pg_bin/'postgres', '-D', self.pg_data, '-h', '', '-k', self.pg_socket,
                              '-p', '55439', '-c', 'logging_collector=off', '-c', 'log_min_messages=error'],
                        [self.pg_bin/'pg_isready', '-h', self.pg_socket, '-p', '55439', '-U', 'stdnum'],
                        self.pg_data/'postmaster.pid', self.pg_data)
            self.run([self.pg_bin/'createdb', '-h', self.pg_socket, '-p', '55439', '-U', 'stdnum', 'stdnum'], 'pg-createdb')
            self.configs['pg'] = {'driver': 'pdo_pgsql', 'host': str(self.pg_socket), 'port': 55439, 'user': 'stdnum', 'dbname': 'stdnum'}
        if 'mariadb' in selected:
            self.run(['mariadb-install-db', '--no-defaults', '--datadir='+str(self.maria_data),
                      '--auth-root-authentication-method=normal', '--skip-test-db'], 'mariadb-init')
            server = ['mariadbd', '--no-defaults', '--datadir='+str(self.maria_data),
                      '--socket='+str(self.maria_socket), '--pid-file='+str(self.work/'mariadb.pid'),
                      '--skip-networking', '--character-set-server=utf8mb4', '--collation-server=utf8mb4_unicode_ci',
                      '--innodb-buffer-pool-size=64M', '--log-error=/dev/stderr']
            self.launch('mariadb', server,
                        ['mariadb-admin', '--no-defaults', '--protocol=SOCKET', '--socket='+str(self.maria_socket), '--user=root', 'ping'],
                        self.work/'mariadb.pid', self.maria_data)
            self.run(['mariadb', '--no-defaults', '--protocol=SOCKET', '--socket='+str(self.maria_socket), '--user=root',
                      '--execute=CREATE DATABASE stdnum CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'], 'mariadb-createdb')
            self.configs['mariadb'] = {'driver': 'pdo_mysql', 'unix_socket': str(self.maria_socket), 'user': 'root', 'dbname': 'stdnum', 'charset': 'utf8mb4'}
        for name, config in list(self.configs.items()):
            target = self.work/(name+'.json'); target.write_text(json.dumps(config)+'\n'); self.configs[name] = target
        return self.configs

    def close(self):
        errors = []
        stopped = {}
        # First stop every owned service. Never hold one open while waiting
        # for another server's output, resource accounting or exit receipt.
        for name in reversed(self.started):
            thread, thread_errors = self.servers[name]
            if not thread.is_alive():
                errors.append(name+': '+('; '.join(thread_errors) or 'server exited unexpectedly'))
                continue
            try:
                if name == 'pg':
                    pid = self.own_pid(self.pg_data/'postmaster.pid', self.pg_data)
                    self.run([self.pg_bin/'pg_ctl', '-D', self.pg_data, '-m', 'fast', '-w', '-t', '30', 'stop'], 'pg-stop')
                else:
                    pid = self.own_pid(self.work/'mariadb.pid', self.maria_data)
                    self.run(['mariadb-admin', '--no-defaults', '--protocol=SOCKET', '--socket='+str(self.maria_socket),
                              '--user=root', '--connect-timeout=5', '--shutdown-timeout=30', 'shutdown'], 'mariadb-stop')
                stopped[name] = pid
            except Exception as error:
                errors.append(name+': '+str(error))
                if name in self.cancel:
                    self.cancel[name].set()
                stopped[name] = None

        # The server can exit while checked_run is still accounting for the
        # final sample. Give all monitors one separate, finite drain deadline.
        deadline = time.monotonic()+self.drain_timeout
        for name in stopped:
            thread = self.servers[name][0]
            thread.join(max(0, deadline-time.monotonic()))
            if thread.is_alive():
                errors.append(f'{name}: monitor did not finish within {self.drain_timeout} seconds')
                if name in self.cancel:
                    self.cancel[name].set()
        deadline = time.monotonic()+self.cancel_timeout
        for name, pid in stopped.items():
            thread, thread_errors = self.servers[name]
            if thread.is_alive() and name in self.cancel:
                thread.join(max(0, deadline-time.monotonic()))
            errors.extend(name+': '+detail for detail in thread_errors)
            if pid is not None and (Path('/proc')/str(pid)).exists():
                errors.append(name+': owned database process remains after shutdown')
        if errors:
            raise RuntimeError('Private database shutdown failed: '+ '; '.join(errors))


class TeardownError(RuntimeError):
    """The selected hosts finished but their private databases did not close cleanly."""


@contextmanager
def matrix_session(manager, databases):
    results = {}

    def shutdown():
        started = time.monotonic()
        outcome = {'passed': False}
        try:
            databases.close()
            outcome['passed'] = True
        except BaseException as error:
            outcome['error'] = str(error)
            raise
        finally:
            outcome['seconds'] = round(time.monotonic()-started, 3)
            (manager.work/'teardown.json').write_text(json.dumps(outcome, indent=2)+'\n')

    try:
        try:
            yield results
            # A crash during teardown must leave the completed host observations
            # readable without a successful launcher status or a reusable lease.
            pending = dict(results, passed=False, complete_matrix=False, teardown_receipt='teardown.json')
            (manager.work/'execution-summary.json').write_text(json.dumps(pending, indent=2)+'\n')
        except BaseException as original:
            try:
                shutdown()
            except Exception as error:
                raise original from error
            raise
        try:
            shutdown()
        except Exception as error:
            raise TeardownError(str(error)) from error
        manager.complete_external(results)
    finally:
        manager.close()


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--work-dir', type=Path)
    parser.add_argument('--list', action='store_true', help='Print the release graph definitions without execution')
    parser.add_argument('--only', action='append', default=[], help='Execute only these graph IDs; a subset never earns a complete-matrix claim')
    parser.add_argument('--jobs', type=int, choices=[1, 2], default=1)
    parser.add_argument('--allow-package-downloads', action='store_true', help='Permit Composer dist downloads when the qualified cache lacks a package')
    parser.add_argument('--cached-repository', type=Path)
    parser.add_argument('--repository-url', help='Qualified loopback dependency transport repository')
    parser.add_argument('--pg-bin', type=Path, default=Path('/usr/lib/postgresql/16/bin'))
    rows = graphs()
    consumers = ['8.3', '8.4', '8.5']
    for runtime in sorted({row['php'] for row in rows}):
        version = runtime.replace('.', '')
        parser.add_argument('--php'+version, default='php'+runtime)
        parser.add_argument('--sqlite'+version, type=Path, help='Qualified directory with matching pdo_sqlite.so and sqlite3.so')
    for runtime in consumers:
        version = runtime.replace('.', '')
        parser.add_argument('--tooling'+version, type=Path, help='Compatible external dev tooling for the no-dev consumer')
    args = parser.parse_args()
    if args.cached_repository and args.repository_url: parser.error('Choose one explicit dependency repository')
    if args.list: print(json.dumps(rows, indent=2)); return
    if args.work_dir is None: parser.error('--work-dir is required for execution')
    names = {r['name'] for r in rows}
    if len(set(args.only)) != len(args.only) or set(args.only)-names: parser.error('Unknown or duplicated selected graph')
    if args.only: rows = [r for r in rows if r['name'] in args.only]
    source = Path(__file__).resolve().parents[2]
    manager = Workspace(source, args.work_dir, max_work_bytes=32768*MIB, max_output_bytes=16*MIB, reserve_bytes=4096*MIB)
    initial_source = source_identity(source)
    environment = manager.environment()
    environment['COMPOSER_AUTH'] = '{}'
    if not args.allow_package_downloads and not args.repository_url: environment['COMPOSER_DISABLE_NETWORK'] = '1'
    runtime_env = {}; runtime_rows = {}
    for runtime in sorted({row['php'] for row in rows}):
        version = runtime.replace('.', '')
        php = shutil.which(getattr(args, 'php'+version))
        if php is None: raise RuntimeError('Requested runtime is absent: '+version)
        php = os.path.abspath(php)
        env = dict(environment)
        modules = getattr(args, 'sqlite'+version)
        if modules:
            modules = modules.resolve(strict=True); scan = manager.work/('ini'+version); scan.mkdir()
            for file in ['pdo_sqlite.so', 'sqlite3.so']:
                if not (modules/file).is_file(): raise RuntimeError('Missing matching SQLite module '+str(modules/file))
            (scan/'sqlite.ini').write_text('extension='+str(modules/'pdo_sqlite.so')+'\nextension='+str(modules/'sqlite3.so')+'\n')
            env['PHP_INI_SCAN_DIR'] = env.get('PHP_INI_SCAN_DIR', '')+os.pathsep+str(scan)
        observed = json.loads(checked_run([php, '-r', 'echo json_encode([PHP_VERSION,extension_loaded("pdo_sqlite"),extension_loaded("sqlite3")]);'], source, env, manager.work/('runtime'+version+'.log')))
        if not observed[0].startswith(runtime+'.') or not all(observed[1:]): raise RuntimeError('Runtime/SQLite qualification failed: '+str(observed))
        runtime_env[runtime] = (php, env, observed[0])
        runtime_rows[version] = {'binary': php, 'sha256': digest(Path(php).resolve()), 'observed': observed,
                                 'sqlite': {file: digest(modules/file) for file in ['pdo_sqlite.so', 'sqlite3.so']} if modules else None}
    (manager.work/'runtimes.json').write_text(json.dumps(runtime_rows, indent=2)+'\n')
    databases = PrivateDatabases(manager.work/'databases', environment, args.pg_bin)
    selected_databases = {part.split('=', 1)[1] for row in rows for part in row['arguments'] if part.startswith('--database=')}
    database_locks = {name: threading.Lock() for name in selected_databases}
    results = []
    with matrix_session(manager, databases) as summary:
        configs = databases.start(selected_databases) if selected_databases else {}
        def run_graph(row):
            php, env, version = runtime_env[row['php']]
            env = dict(env)
            work = manager.work/row['name']
            arguments = []
            for part in row['arguments']:
                arguments.append('--database-config='+str(configs[part.split('=', 1)[1]]) if part.startswith('--database=') else part)
            command = [sys.executable, str(source/'tests/Integration'/row['kind']/'run.py'), '--work-dir='+str(work), '--php='+php, *arguments]
            if args.cached_repository: command.append('--cached-repository='+str(args.cached_repository.resolve()))
            if args.repository_url: command.append('--repository-url='+args.repository_url)
            checked_run(command, source, env, manager.work/(row['name']+'.log'))
            result = json.loads((work/'result.json').read_bytes())
            if result['php'] != version or Path(result['php_binary']).resolve() != Path(php).resolve():
                raise RuntimeError('The application used a different PHP runtime: '+row['name'])
            audit = None
            if row['kind'] in ['laravel', 'symfony']:
                checked_run([sys.executable, str(source/'tests/Integration/laravel/audit.py'), '--app-dir='+str(work), '--out='+str(work/'actual-audit'), '--php='+php], source, env, manager.work/(row['name']+'-audit.log'))
                audit = json.loads((work/'actual-audit/result.json').read_bytes())
                qualify_audit(audit)
            return {'graph': row, 'command': command, 'result': result, 'audit': audit, 'lock_sha256': installed_lock(work)}
        with ThreadPoolExecutor(max_workers=args.jobs) as pool:
            futures = {pool.submit(run_graph_isolated, row, run_graph, database_locks): row for row in rows}
            for future in as_completed(futures):
                row = futures[future]
                try:
                    result = future.result()
                except BaseException:
                    for pending in futures: pending.cancel()
                    raise
                results.append(result)
                (manager.work/'progress.json').write_text(json.dumps(results, indent=2)+'\n')
                print(json.dumps({'completed': len(results), 'selected': len(rows), 'graph': row['name']}), flush=True)
        cores = []
        if not args.only:
            for runtime in consumers:
                version = runtime.replace('.', '')
                tooling = getattr(args, 'tooling'+version)
                if tooling is None: raise RuntimeError('A complete run requires compatible --tooling'+version)
                php, env, expected_php = runtime_env[runtime]
                work = manager.work/('core'+version)
                command = [sys.executable, str(source/'tests/Integration/verification_storage.py'), 'core', '--php='+php, '--work-dir='+str(work), '--tooling-dir='+str(tooling.resolve())]
                checked_run(command, source, env, manager.work/('core'+version+'.log'))
                result = json.loads((work/'result.json').read_bytes())
                if result['php'] != expected_php: raise RuntimeError('The consumer used a different PHP runtime: '+runtime)
                audit = checked_run([php, shutil.which('composer'), 'audit', '--locked', '--format=json'], work, dict(env, COMPOSER_DISABLE_NETWORK='0'), manager.work/('core'+version+'-audit.log'))
                qualify_core_audit(audit)
                cores.append({'command': command, 'result': result, 'lock_sha256': installed_lock(work)})
        tool_changes = qualify_tool_changes(initial_source, source_identity(source))
        qualify_population(rows, [result['graph'] for result in results])
        summary.update({'passed': True, 'complete_matrix': not args.only, 'application_hosts': len(results), 'no_dev_consumers': len(cores),
                   'workers_per_host': 28, 'simultaneous_hosts': args.jobs, 'graphs': sorted(results, key=lambda r: r['graph']['name']), 'cores': cores,
                   'unconsumed_tool_changes': tool_changes, 'full_snapshot_current': not tool_changes, 'host_reuse_allowed': False})
    print(json.dumps({'passed': True, 'complete_matrix': summary['complete_matrix'], 'application_hosts': len(results), 'no_dev_consumers': len(cores)}))


def cli():
    try:
        main()
    except TeardownError as error:
        print(error, file=sys.stderr)
        raise SystemExit(3) from error


if __name__ == '__main__':
    cli()
