# SPDX-License-Identifier: MIT
"""Admission controls for the supported application matrix."""
from pathlib import Path
import importlib.util
from concurrent.futures import ThreadPoolExecutor
import hashlib
import json
import tempfile
import threading
import unittest

spec = importlib.util.spec_from_file_location('host_matrix', Path(__file__).with_name('run-host-matrix.py'))
host_matrix = importlib.util.module_from_spec(spec)
spec.loader.exec_module(host_matrix)


class HostMatrixTests(unittest.TestCase):
    def test_matrix_binds_each_installed_graph_to_its_own_lock(self):
        with tempfile.TemporaryDirectory() as temporary:
            app = Path(temporary)
            packages = app/'vendor/composer/installed.json'
            packages.parent.mkdir(parents=True)
            original = [{'name': 'example/dependency', 'version': '1.0', 'source': {'reference': 'a'},
                         'dist': {'reference': 'b'}}]
            lock = app/'composer.lock'
            lock.write_text(json.dumps({'packages': original, 'packages-dev': []}))
            expected = hashlib.sha256(lock.read_bytes()).hexdigest()
            intact = json.dumps({'packages': original})
            packages.write_text(intact)
            self.assertEqual(host_matrix.installed_lock(app), expected)
            for damaged in [[], original * 2, [{**original[0], 'source': {'reference': 'different'}}],
                            [{**original[0], 'dist': {'reference': 'different'}}]]:
                fault = json.dumps({'packages': damaged})
                self.assertNotEqual(fault, intact)
                packages.write_text(fault)
                self.assertEqual(packages.read_text(), fault)
                with self.assertRaises(RuntimeError):
                    host_matrix.installed_lock(app)
                packages.write_text(intact)
                self.assertEqual(packages.read_text(), intact)
                self.assertEqual(host_matrix.installed_lock(app), expected)

    def test_supported_application_population(self):
        rows = host_matrix.graphs()
        self.assertEqual(50, len(rows))
        expected = {
            f'laravel{major}-php{php}-current': (php, [f'--framework={major}', f'--framework-version={version}'])
            for major, version in [(12, '12.77.0'), (13, '13.46.0')]
            for php in ['8.3', '8.4', '8.5']
        }
        expected['laravel13-faker-php8.4'] = ('8.4', ['--framework=13', '--fakerphp=1.24.1'])
        self.assertEqual(expected, {r['name']: (r['php'], r['arguments']) for r in rows if r['kind'] == 'laravel'})
        self.assertEqual(14, sum(r['kind'] == 'symfony' for r in rows))
        self.assertEqual(29, sum(r['kind'] == 'doctrine' for r in rows))
        self.assertEqual({'symfony', 'doctrine'}, {r['kind'] for r in rows if '--symfony=8.2' in r['arguments']})

    def test_supported_hosts_require_clean_installed_audits(self):
        clean = {'installed_matches_lock': True, 'abandoned': [], 'exit': 0,
                 'advisory_count': 0, 'advisories': [], 'ignored_advisories': []}
        host_matrix.qualify_audit(clean)
        for differences in [{'installed_matches_lock': False}, {'abandoned': ['example/package']},
                            {'exit': 1}, {'advisory_count': 1},
                            {'ignored_advisories': ['PKSA-yxbx-3c9s-cjt9']},
                            {'advisories': [{'advisoryId': 'PKSA-b41t-wbzk-9q51'}]}]:
            with self.subTest(differences=differences), self.assertRaises(RuntimeError):
                host_matrix.qualify_audit({**clean, **differences})

    def concurrent_graph_peak(self, backends):
        lock = threading.Lock()
        first_entered = threading.Event()
        second_attempted = threading.Event()
        both_entered = threading.Event()
        release = threading.Event()
        active = peak = 0
        rows = [{'name': str(i), 'arguments': [] if name is None else ['--database='+name]}
                for i, name in enumerate(backends)]
        database_locks = {name: threading.Lock() for name in backends if name is not None}

        def execute(row):
            nonlocal active, peak
            with lock:
                active += 1
                peak = max(peak, active)
                first_entered.set()
                if active == 2: both_entered.set()
            try:
                self.assertTrue(release.wait(3), 'The test must release every callback')
                return row['name']
            finally:
                with lock: active -= 1

        def second():
            second_attempted.set()
            return host_matrix.run_graph_isolated(rows[1], execute, database_locks)

        with ThreadPoolExecutor(max_workers=2) as pool:
            first = pool.submit(host_matrix.run_graph_isolated, rows[0], execute, database_locks)
            try:
                self.assertTrue(first_entered.wait(2), 'The first callback must execute')
                other = pool.submit(second)
                self.assertTrue(second_attempted.wait(2), 'The second worker must attempt execution')
                both_entered.wait(1)
            finally:
                release.set()
            self.assertEqual([first.result(2), other.result(2)], ['0', '1'])
        return peak

    def test_hosts_sharing_each_external_database_execute_one_at_a_time(self):
        for backend in ['mariadb', 'pg']:
            with self.subTest(backend=backend):
                self.assertEqual(self.concurrent_graph_peak([backend, backend]), 1)

    def test_different_databases_and_ordinary_graphs_can_execute_concurrently(self):
        for backends in [['mariadb', 'pg'], [None, None]]:
            with self.subTest(backends=backends):
                self.assertEqual(self.concurrent_graph_peak(backends), 2)



if __name__ == '__main__': unittest.main()
