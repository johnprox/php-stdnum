#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Shared, bounded storage for disposable verification; never caches test results."""
from pathlib import Path
from contextlib import contextmanager
import argparse
import atexit
import fcntl
import hashlib
import json
import os
import re
import selectors
import shutil
import signal
import stat
import subprocess
import time
import uuid

MIB = 1024 * 1024
IGNORED = {'vendor', 'node_modules', '.git', 'var', 'build', '.pest', '.phpunit.cache', '__pycache__'}
MUTATION_STORAGE = 'STDNUM_VERIFY_MUTATION_STORAGE'
MUTATION_PACKAGES = ('pest','pest-plugin-mutate')
MOUNTINFO_PATH = Path('/proc/self/mountinfo')


def digest(path):
    result = hashlib.sha256()
    with Path(path).open('rb') as stream:
        for block in iter(lambda: stream.read(MIB), b''):
            result.update(block)
    return result.hexdigest()


def signature(value):
    return hashlib.sha256(json.dumps(value, sort_keys=True, separators=(',', ':')).encode()).hexdigest()


def open_lease(path):
    try:
        descriptor = os.open(path, os.O_RDWR | os.O_CREAT | os.O_NOFOLLOW | os.O_CLOEXEC, 0o600)
    except OSError as error:
        raise RuntimeError('Refusing a symlink or inaccessible workspace lease') from error
    info = os.fstat(descriptor)
    if not stat.S_ISREG(info.st_mode) or info.st_uid != os.getuid():
        os.close(descriptor)
        raise RuntimeError('Workspace lease must be a regular file owned by the current UID')
    return os.fdopen(descriptor, 'a+b')


def source_identity(source):
    source = Path(source).resolve()
    names = subprocess.check_output(['git', 'ls-files', '--cached', '--others', '--exclude-standard', '-z'], cwd=source).split(b'\0')
    result = {}
    for raw in sorted(set(filter(None, names))):
        name = os.fsdecode(raw)
        if set(Path(name).parts) & IGNORED:
            continue
        path = source / name
        if path.is_symlink():
            raise RuntimeError('Source symlink cannot qualify an independent physical host: ' + name)
        if not path.is_file():
            raise RuntimeError('Selected source file is missing: ' + name)
        result[name] = {'sha256': digest(path), 'bytes': path.stat().st_size, 'mode': stat.S_IMODE(path.stat().st_mode)}
    if not result:
        raise RuntimeError('An empty source snapshot cannot qualify a host')
    return result


def tree_identity(root):
    root = Path(root).resolve()
    result = {}
    for path in sorted(root.rglob('*')):
        name = str(path.relative_to(root))
        if path.is_symlink():
            if not path.resolve().is_relative_to(root):
                raise RuntimeError('Dependency symlink escapes its physical host: ' + name)
            result[name] = {'link': os.readlink(path)}
        elif path.is_file():
            result[name] = {'sha256': digest(path), 'mode': stat.S_IMODE(path.stat().st_mode)}
        elif not path.is_dir():
            raise RuntimeError('Unexpected special dependency file: ' + name)
    return result


def existing_ancestor(path):
    while not path.exists():
        path = path.parent
    return path


def require_data_filesystem(work, root=None):
    work = Path(work).resolve()
    default = Path(__file__).resolve().parents[2].parent / 'stdnum-verification'
    root = Path(root or os.environ.get('STDNUM_VERIFY_ROOT', default)).resolve()
    source_device = default.parent.stat().st_dev
    if existing_ancestor(root).stat().st_dev == Path('/').stat().st_dev != source_device:
        raise RuntimeError('Verification storage must use the data filesystem, not the smaller root filesystem')
    if existing_ancestor(work).stat().st_dev != existing_ancestor(root).stat().st_dev:
        raise RuntimeError('Workspace and verification storage must use the same data filesystem')
    return root


def storage_environment(work, root=None, *, base=None, reserve_bytes=2048*MIB,
                        max_work_bytes=8192*MIB, max_output_bytes=16*MIB):
    work = Path(work).resolve()
    root = require_data_filesystem(work, root)
    if any(value < 0 for value in [reserve_bytes, max_work_bytes, max_output_bytes]) or not max_work_bytes or not max_output_bytes:
        raise RuntimeError('Storage budgets must be positive; the free-space reserve may be zero')
    env = dict(os.environ if base is None else base)
    env.pop(MUTATION_STORAGE,None)  # A new host cannot inherit another subject's accounting roots.
    for directory in [work / 'tmp', root / 'cache/composer', root / 'cache/npm', root / 'locks']:
        directory.mkdir(parents=True, exist_ok=True)
    env.update(TMPDIR=str(work / 'tmp'), TMP=str(work / 'tmp'), TEMP=str(work / 'tmp'),
               COMPOSER_CACHE_DIR=str(root / 'cache/composer'), npm_config_cache=str(root / 'cache/npm'),
               STDNUM_VERIFY_ROOT=str(root), STDNUM_VERIFY_WORKSPACE=str(work),
               STDNUM_VERIFY_RESERVE_BYTES=str(reserve_bytes), STDNUM_VERIFY_MAX_WORK_BYTES=str(max_work_bytes),
               STDNUM_VERIFY_MAX_OUTPUT_BYTES=str(max_output_bytes))
    env.setdefault('STDNUM_VERIFY_RESERVE_INODES', '65536')
    return env


def mutation_storage_environment(source, work, environment):
    """Enroll only the two stock Pest packages' writable .temp directories and the live workspace."""
    roots = [work, *(source/'vendor/pestphp'/name for name in MUTATION_PACKAGES)]
    registration = []
    for path in roots:
        if path != path.resolve(strict=True) or not path.is_dir():
            raise RuntimeError('Indirect mutation accounting parent: '+str(path))
        info = path.stat()
        if info.st_dev != work.stat().st_dev:
            raise RuntimeError('Mutation outputs must share the monitored workspace filesystem')
        initial = None
        if path != work:
            try:
                tmp_info = (path/'.temp').lstat()
            except FileNotFoundError:
                pass
            else:
                if not stat.S_ISDIR(tmp_info.st_mode) or tmp_info.st_dev != info.st_dev:
                    raise RuntimeError('Indirect or foreign Pest output directory')
                initial = [tmp_info.st_dev,tmp_info.st_ino]
        registration.append([str(path),info.st_dev,info.st_ino,initial])
    if 'STDNUM_VERIFY_WORKSPACE' in environment and Path(environment['STDNUM_VERIFY_WORKSPACE']) != work:
        raise RuntimeError('Mutation accounting workspace differs from its managed command')
    return {**environment,MUTATION_STORAGE:json.dumps(registration,separators=(',',':'))}


def mutation_allocated_bytes(work, registration):
    """Charge allocated blocks once across the workspace and Pest's stock package-local outputs."""
    entries = json.loads(registration)
    if len(entries) != 3 or entries[0][0] != str(work):
        raise RuntimeError('Foreign mutation accounting registration')
    parents = [Path(row[0]) for row in entries]
    if any(path.parts[-3:] != ('vendor','pestphp',name) or path.parent != parents[1].parent
           for path,name in zip(parents[1:],MUTATION_PACKAGES)):
        raise RuntimeError('Foreign Pest accounting parent')
    seen = set()
    flags = os.O_DIRECTORY | os.O_NOFOLLOW | os.O_CLOEXEC

    def charge(info):
        key = (info.st_dev,info.st_ino)
        if info.st_dev != entries[0][1]:
            raise RuntimeError('Mutation output crossed the registered filesystem')
        if key in seen:
            return 0
        seen.add(key)
        return info.st_blocks * 512

    def directory(fd):
        total = charge(os.fstat(fd))
        with os.scandir(fd) as items:
            for entry in items:
                try:
                    info = entry.stat(follow_symlinks=False)
                    if not stat.S_ISDIR(info.st_mode):
                        total += charge(info)
                        continue
                    if (info.st_dev,info.st_ino) in seen:
                        continue
                    try:
                        child = os.open(entry.name,flags,dir_fd=fd)
                    except PermissionError:
                        # A mutated mkdir mode can deny access until the worker cleans up.
                        time.sleep(0.25)
                        child = os.open(entry.name,flags,dir_fd=fd)
                    try:
                        if not os.path.samestat(info,os.fstat(child)):
                            raise RuntimeError('Mutation output directory changed while sampling')
                        total += directory(child)
                    finally:
                        os.close(child)
                except FileNotFoundError:
                    # A worker may unlink an enumerated temporary. Confirm the name really vanished in the same directory.
                    try:
                        os.stat(entry.name,dir_fd=fd,follow_symlinks=False)
                    except FileNotFoundError:
                        continue
                    raise RuntimeError('Mutation output was replaced during the allocation sample')
        return total

    total = 0
    for index,(path,dev,ino,initial) in enumerate(entries):
        path = Path(path)
        if path.resolve(strict=True) != path:
            raise RuntimeError('Substituted mutation accounting parent')
        fd = os.open(path,flags)
        try:
            info = os.fstat(fd)
            if (info.st_dev,info.st_ino) != (dev,ino):
                raise RuntimeError('Mutation accounting parent changed')
            if index == 0:
                total += directory(fd)
            else:
                try:
                    owned = os.open('.temp',flags,dir_fd=fd)
                except FileNotFoundError:
                    if initial is not None:
                        raise RuntimeError('An enrolled Pest output directory disappeared')
                    continue  # Pest creates the package-local output directory on first use.
                try:
                    current = os.fstat(owned)
                    if initial is not None and [current.st_dev,current.st_ino] != initial:
                        raise RuntimeError('An enrolled Pest output directory changed')
                    total += directory(owned)
                finally:
                    os.close(owned)
        finally:
            os.close(fd)
    return total


def check_budget(environment, *, include_workspace=True):
    work = Path(environment['STDNUM_VERIFY_WORKSPACE'])
    if shutil.disk_usage(work).free < int(environment['STDNUM_VERIFY_RESERVE_BYTES']):
        raise RuntimeError('Verification free-space reserve exhausted before ENOSPC')
    capacity = os.statvfs(work)
    inode_reserve = int(environment.get('STDNUM_VERIFY_RESERVE_INODES', '65536'))
    if capacity.f_files == 0:
        if inode_reserve != 0:
            raise RuntimeError('Filesystem reports no inode capacity; explicitly set STDNUM_VERIFY_RESERVE_INODES=0')
    elif inode_reserve < 1 or capacity.f_favail < inode_reserve:
        raise RuntimeError('Verification free-inode reserve exhausted before ENOSPC')
    if include_workspace and MUTATION_STORAGE in environment:
        size = mutation_allocated_bytes(work,environment[MUTATION_STORAGE])
        if size > int(environment['STDNUM_VERIFY_MAX_WORK_BYTES']):
            raise RuntimeError(f'Mutation workspace budget exceeded including package-local allocations: {size} bytes')
        return size
    elif include_workspace:
        size = 0
        for path in work.rglob('*'):
            try:
                entry = path.lstat()
            except FileNotFoundError:
                continue  # A sibling worker removed a temporary file after enumeration.
            if not stat.S_ISDIR(entry.st_mode):
                size += entry.st_size
        if size > int(environment['STDNUM_VERIFY_MAX_WORK_BYTES']):
            raise RuntimeError('Verification workspace budget exceeded')


@contextmanager
def download_cache_lock(command, environment):
    names = {Path(str(part)).name for part in command[:2]}
    tool = 'composer' if names & {'composer', 'composer.phar'} else 'npm' if names & {'npm', 'npm-cli.js'} else None
    if tool is None:
        yield
        return
    path = Path(environment['STDNUM_VERIFY_ROOT']) / 'locks' / (tool + '-downloads.lock')
    with open_lease(path) as lock:
        fcntl.flock(lock, fcntl.LOCK_EX)
        try:
            yield
        finally:
            fcntl.flock(lock, fcntl.LOCK_UN)


def _exited(pid):
    # Observe the child without releasing its PID or process group.
    return os.waitid(os.P_PID, pid, os.WEXITED | os.WNOHANG | os.WNOWAIT) is not None


def _cancel_session(process):
    # Only the spawning thread waits or signals. Its unreaped child pins
    # the fresh session even if the leader exits before a worker.
    pid = process.pid
    exited = _exited(pid)  # waitid refuses a non-child.
    if os.getsid(pid) != pid or os.getpgid(pid) != pid:
        raise RuntimeError('Refusing to stop a non-private process group')
    if not exited:
        os.killpg(pid, signal.SIGTERM)
        deadline = time.monotonic() + 5
        while not _exited(pid) and time.monotonic() < deadline:
            time.sleep(.05)
    # A worker may have closed its pipes and outlived its leader.
    os.killpg(pid, signal.SIGKILL)


def checked_run(command, cwd, environment, logfile, *, stderr_log=None, reject_stderr=False, supervise=None):
    """Stream capped output; resource failures terminate only this owned process group."""
    logfile = Path(logfile)
    allocated_peak = check_budget(environment)
    allocated_final = None
    limit = int(environment['STDNUM_VERIFY_MAX_OUTPUT_BYTES'])
    seen = 0
    captured = bytearray()
    error_bytes = bytearray()
    failure = None
    process = None
    with download_cache_lock(command, environment), logfile.open('wb') as output:
        check_budget(environment)
        error_output = Path(stderr_log).open('wb') if stderr_log is not None else None
        process = subprocess.Popen(command, cwd=cwd, env=environment, stdout=subprocess.PIPE,
                                   stderr=subprocess.PIPE if error_output else subprocess.STDOUT, start_new_session=True)
        selector = selectors.DefaultSelector()
        selector.register(process.stdout, selectors.EVENT_READ, 'stdout')
        if error_output:
            selector.register(process.stderr, selectors.EVENT_READ, 'stderr')
        last_size = time.monotonic()
        try:
            # A supervised command can close its pipes before exiting.
            while selector.get_map() or (supervise and not _exited(process.pid)):
                if supervise:
                    supervise(process.pid)
                for key, _ in selector.select(.25):
                    block = os.read(key.fileobj.fileno(), 65536)
                    if not block:
                        selector.unregister(key.fileobj)
                        continue
                    seen += len(block)
                    retained = block[:max(0, limit - len(captured) - len(error_bytes))]
                    stream, buffer = (error_output, error_bytes) if key.data == 'stderr' else (output, captured)
                    stream.write(retained)
                    stream.flush()
                    buffer.extend(retained)
                    if seen > limit:
                        raise RuntimeError('Verification output budget exceeded; truncated output receives no acceptance credit')
                allocated = check_budget(environment, include_workspace=time.monotonic() - last_size >= 5)
                if allocated is not None:
                    allocated_peak = max(allocated_peak,allocated)
                if time.monotonic() - last_size >= 5:
                    last_size = time.monotonic()
            if MUTATION_STORAGE in environment:
                process.wait()
                allocated_final = check_budget(environment)
                allocated_peak = max(allocated_peak,allocated_final)
            if reject_stderr and error_bytes:
                raise RuntimeError('Command stderr is nonempty; the comparison is not qualified')
        except BaseException as error:
            failure = str(error)
            if not supervise and process.poll() is None:
                os.killpg(process.pid, signal.SIGTERM)
                try:
                    process.wait(timeout=5)
                except subprocess.TimeoutExpired:
                    os.killpg(process.pid, signal.SIGKILL)
            raise
        finally:
            if supervise and process.returncode is None:
                _cancel_session(process)
            selector.close()
            process.stdout.close()
            if process.stderr:
                process.stderr.close()
            if error_output:
                error_output.close()
            code = process.wait(timeout=5 if supervise else None)
            report = {'argv': [str(p) for p in command], 'exit': code, 'output_bytes_seen': seen,
                      'retained_bytes': len(captured) + len(error_bytes), 'truncated': seen > limit,
                      'stderr_bytes_retained': len(error_bytes),
                      'resource_failure': failure, 'passed': code == 0 and failure is None and seen <= limit}
            if allocated_peak is not None:
                report.update(peak_sampled_mutation_allocated_bytes=allocated_peak,final_mutation_allocated_bytes=allocated_final)
            logfile.with_suffix(logfile.suffix + '.status.json').write_text(json.dumps(report, indent=2) + '\n')
    if process.returncode:
        raise RuntimeError(f'Command exited {process.returncode}; see {logfile}')
    return captured.decode('utf-8', errors='replace')


def runtime_identity(php, environment):
    code = '$e=[];foreach(get_loaded_extensions()as$n)$e[$n]=phpversion($n);ksort($e);$s=[];foreach(["memory_limit","error_reporting","display_errors","log_errors","default_charset","opcache.enable_cli","zend.assertions","date.timezone","sys_temp_dir","extension_dir"]as$n)$s[$n]=ini_get($n);echo json_encode([PHP_VERSION,PHP_INT_SIZE,$e,$s,php_ini_loaded_file(),php_ini_scanned_files()],JSON_THROW_ON_ERROR);'
    observed = json.loads(subprocess.check_output([php, '-r', code], env=environment))
    ini_files = [p.strip() for raw in observed[-2:] if raw for p in raw.split(',') if p.strip()]
    return {'binary': str(Path(php).resolve()), 'binary_sha256': digest(Path(php).resolve()),
            'runtime': observed, 'ini_files_sha256': {p: digest(p) for p in ini_files}}


def assert_owned_workspace(work):
    marker = work / '.verification-host.json'
    owner = os.getuid()
    if work.is_symlink() or not work.is_dir() or work.stat().st_uid != owner:
        raise RuntimeError('Cleanup refuses a foreign UID or symlink workspace')
    if marker.is_symlink() or not marker.is_file() or marker.stat().st_uid != owner or marker.stat().st_dev != work.stat().st_dev:
        raise RuntimeError('Cleanup requires a same-UID/device regular ownership marker')
    for path in work.rglob('*'):
        observed = path.lstat()
        if observed.st_uid != owner or observed.st_dev != work.stat().st_dev:
            raise RuntimeError('Cleanup refuses foreign UID/device workspace entries: ' + str(path))


def assert_inactive(work):
    assert_owned_workspace(work)
    if not MOUNTINFO_PATH.is_file():
        raise RuntimeError('Mount metadata is unavailable; cleanup cannot be qualified')
    for line in MOUNTINFO_PATH.read_text().splitlines():
        fields = line.split()
        if len(fields) < 6:
            raise RuntimeError('Invalid mount metadata; cleanup refused')
        mount = Path(re.sub(r'\\([0-7]{3})', lambda m: chr(int(m[1], 8)), fields[4]))
        if mount.is_relative_to(work):
            raise RuntimeError('Cleanup refuses nested mounts, including same-device bind mounts: ' + str(mount))
    for path in work.rglob('.git'):
        raise RuntimeError('Cleanup refuses nested Git repositories: ' + str(path))
    for process in Path('/proc').iterdir():
        if not process.name.isdigit() or int(process.name) == os.getpid():
            continue
        try:
            if process.stat().st_uid != os.getuid():
                continue
            for path in [process / 'cwd', *list((process / 'fd').iterdir())]:
                try:
                    target = Path(os.readlink(path).removesuffix(' (deleted)'))
                    if target.is_absolute() and target.is_relative_to(work):
                        raise RuntimeError('Cleanup refuses live process files: ' + process.name)
                except (FileNotFoundError, PermissionError, OSError):
                    continue
        except (FileNotFoundError, PermissionError, ProcessLookupError):
            continue


class Workspace:
    """A leased disposable host; explicit reuse requires exact source/runtime/config/lock/payload."""
    def __init__(self, source, work, root=None, *, reuse_lock_sha256=None, **limits):
        if Path(work).absolute().is_symlink():
            raise RuntimeError('A symlink cannot own a verification workspace')
        self.source, self.work = Path(source).resolve(), Path(work).resolve()
        self.fd = None
        self.reuse = reuse_lock_sha256 is not None
        self.previous = None
        if self.work == self.source or self.source in self.work.parents or self.work in self.source.parents:
            raise RuntimeError('Use a workspace outside and separate from the source repository')
        present = self.work.exists() and any(self.work.iterdir())
        if self.work.exists() and self.work.stat().st_uid != os.getuid():
            raise RuntimeError('Workspace belongs to a different UID')
        if present and not self.reuse:
            raise RuntimeError('Existing workspaces require explicit exact-lock host reuse')
        self.env = storage_environment(self.work, root, **limits)
        self.marker = self.work / '.verification-host.json'
        try:
            self.fd = open_lease(self.work / '.verification-host.lock')
            try:
                fcntl.flock(self.fd, fcntl.LOCK_EX | fcntl.LOCK_NB)
            except BlockingIOError:
                raise RuntimeError('Verification workspace is active in another process')
            if self.reuse:
                if not self.marker.is_file():
                    raise RuntimeError('Only a previously qualified managed host can be reused')
                assert_owned_workspace(self.work)
                self.previous = json.loads(self.marker.read_text())
                if self.previous['state'] != 'passed' or self.previous['source_root'] != str(self.source):
                    raise RuntimeError('A failed/incomplete or foreign host cannot be reused')
                if not self.previous.get('host_reuse_allowed', True):
                    raise RuntimeError('This managed execution session is not a reusable dependency host')
                if self.previous['lock_sha256'] != reuse_lock_sha256 or digest(self.work / 'composer.lock') != reuse_lock_sha256:
                    raise RuntimeError('The explicitly pinned dependency lock differs')
                if digest(self.work / 'result.json') != self.previous['result_sha256']:
                    raise RuntimeError('The previous qualified host result was changed')
            self.state = {'schema': 1, 'source_root': str(self.source), 'workspace': str(self.work),
                          'run_id': uuid.uuid4().hex, 'state': 'running', 'test_results_reused': False}
            if not self.reuse:
                self.marker.write_text(json.dumps(self.state, indent=2) + '\n')
            atexit.register(self.close)
        except BaseException:
            self.close()
            raise

    def close(self):
        if self.fd is not None:
            self.fd.close()
            self.fd = None

    def environment(self, base=None):
        result = dict(os.environ if base is None else base)
        result.update(self.env)
        return result

    def snapshot(self):
        selected = source_identity(self.source)
        package = self.work / 'package'
        if self.reuse:
            if signature(selected) != self.previous['source_identity']:
                raise RuntimeError('Current source differs from the reusable host')
            actual = {str(p.relative_to(package)): {'sha256': digest(p), 'bytes': p.stat().st_size,
                       'mode': stat.S_IMODE(p.stat().st_mode)} for p in package.rglob('*') if p.is_file()}
            if actual != selected or any(p.is_symlink() for p in package.rglob('*')):
                raise RuntimeError('Reusable host source snapshot differs')
        else:
            package.mkdir()
            check_budget(self.env)
            for name, row in selected.items():
                target = package / name
                target.parent.mkdir(parents=True, exist_ok=True)
                shutil.copy2(self.source / name, target)
                if digest(target) != row['sha256'] or stat.S_IMODE(target.stat().st_mode) != row['mode']:
                    raise RuntimeError('Physical source snapshot differs: ' + name)
        self.state['source_identity'] = signature(selected)
        return {name: row['sha256'] for name, row in selected.items()}

    def qualify(self, configuration, runtime):
        self.state.update(configuration=signature(configuration), runtime=runtime)
        if self.reuse:
            if self.previous['configuration'] != self.state['configuration']:
                raise RuntimeError('Incompatible host configuration requires a separate workspace')
            if self.previous['runtime'] != runtime:
                raise RuntimeError('Different PHP runtime requires a separate workspace')
            expected = json.loads((self.work / '.verification-vendor.json').read_text())
            if digest(self.work / '.verification-vendor.json') != self.previous['dependency_identity_sha256']:
                raise RuntimeError('Reusable dependency identity record changed')
            if tree_identity(self.work / 'vendor') != expected:
                raise RuntimeError('Reusable dependency payload/version metadata changed')
            assert_inactive(self.work)
            keep = {'package', 'vendor', 'composer.json', 'composer.lock', 'php-bin', 'php-ini',
                    'source-sha256.json', '.verification-host.json', '.verification-host.lock',
                    '.verification-vendor.json', '.verification-prior.json'}
            stale = [p for p in self.work.iterdir() if p.name not in keep]
            outputs = {}
            for path in stale:
                for item in [path, *list(path.rglob('*'))] if path.is_dir() and not path.is_symlink() else [path]:
                    name = str(item.relative_to(self.work))
                    if item.is_symlink():
                        outputs[name] = {'link': os.readlink(item)}
                    elif item.is_file():
                        outputs[name] = {'sha256': digest(item), 'bytes': item.stat().st_size}
            prior = {'result_sha256': self.previous['result_sha256'], 'lock_sha256': self.previous['lock_sha256'],
                     'source_identity': self.previous['source_identity'], 'configuration': self.previous['configuration'],
                     'result_summary': self.previous['result_summary'], 'stale_outputs_sha256': signature(outputs),
                     'stale_files': len(outputs), 'raw_history_archived': False}
            (self.work / '.verification-prior.json').write_text(json.dumps(prior, indent=2) + '\n')
            self.marker.write_text(json.dumps(self.state, indent=2) + '\n')
            stale.sort(key=lambda p: p.name != 'result.json')
            for path in stale:
                if path.is_dir() and not path.is_symlink():
                    shutil.rmtree(path)
                else:
                    path.unlink()
            (self.work / 'tmp').mkdir(exist_ok=True)

    def complete(self, result):
        check_budget(self.env)
        if result.get('passed') is False or signature(source_identity(self.source)) != self.state['source_identity']:
            raise RuntimeError('Failed checks or changed source cannot qualify a reusable host')
        if self.reuse and digest(self.work / 'composer.lock') != self.previous['lock_sha256']:
            raise RuntimeError('The qualified dependency lock changed during execution')
        payload = tree_identity(self.work / 'vendor')
        (self.work / '.verification-vendor.json').write_text(json.dumps(payload, sort_keys=True) + '\n')
        self.state.update(state='passed', lock_sha256=digest(self.work / 'composer.lock'),
                          result_sha256=digest(self.work / 'result.json'),
                          versions_sha256=digest(self.work / 'vendor/composer/installed.json'),
                          result_summary=result)
        self.state['dependency_identity_sha256'] = digest(self.work / '.verification-vendor.json')
        self.marker.write_text(json.dumps(self.state, indent=2) + '\n')

    def complete_external(self, result, lockfile=None):
        """Seal a managed launcher session which uses the repository's installed dependencies."""
        check_budget(self.env)
        self.state.update(state='passed', host_reuse_allowed=False, result_summary=result,
                          source_identity=signature(source_identity(self.source)), lock_sha256=digest(lockfile) if lockfile else None)
        (self.work / 'execution-summary.json').write_text(json.dumps(result, indent=2) + '\n')
        self.state['result_sha256'] = digest(self.work / 'execution-summary.json')
        self.state['result_file'] = 'execution-summary.json'
        self.marker.write_text(json.dumps(self.state, indent=2) + '\n')


def add_storage_arguments(parser):
    parser.add_argument('--storage-root', type=Path, help='Shared cache/session root on the data filesystem')
    parser.add_argument('--reuse-lock-sha256', help='Explicitly reuse this managed host at exactly this pinned lock; rerun every check')
    parser.add_argument('--reserve-mib', type=int, default=2048)
    parser.add_argument('--max-work-mib', type=int, default=8192)
    parser.add_argument('--max-output-mib', type=int, default=16)


def workspace_from_args(args, source, work):
    return Workspace(source, work, args.storage_root, reuse_lock_sha256=args.reuse_lock_sha256,
                     reserve_bytes=args.reserve_mib*MIB, max_work_bytes=args.max_work_mib*MIB,
                     max_output_bytes=args.max_output_mib*MIB)


def argument_identity(args):
    operational = {'work_dir', 'storage_root', 'reuse_lock_sha256', 'reserve_mib', 'max_work_mib', 'max_output_mib'}
    result = {key: str(value.resolve()) if isinstance(value, Path) else value
              for key, value in vars(args).items() if key not in operational}
    module = getattr(args, 'sqlite_module_dir', None)
    if module:
        result['sqlite_modules_sha256'] = {name: digest(Path(module) / name) for name in ['pdo_sqlite.so', 'sqlite3.so']}
    return result


def cleanup_committed(work, source, committed_head, summary):
    """Explicit task-end cleanup, only after operator acceptance and the local commit."""
    work, source, requested_summary = Path(work).absolute(), Path(source).resolve(), Path(summary).absolute()
    if work.is_symlink() or work.resolve() == source or work.resolve() in source.parents or source in work.resolve().parents:
        raise RuntimeError('Cleanup refuses repositories, source ancestors and symlink workspaces')
    work = work.resolve()
    if requested_summary.is_symlink():
        raise RuntimeError('Summary destination must not be a symlink')
    summary = requested_summary.resolve()
    if summary.is_relative_to(work) or summary.is_relative_to(source) or Path.cwd().resolve().is_relative_to(work):
        raise RuntimeError('Summary must remain outside the workspace and source; cleanup must run outside its workspace')
    if summary.exists():
        raise RuntimeError('Summary destination already exists; existing files remain unchanged')
    assert_owned_workspace(work)
    marker = json.loads((work / '.verification-host.json').read_text())
    if marker['source_root'] != str(source) or marker['workspace'] != str(work):
        raise RuntimeError('Workspace ownership marker differs')
    head = subprocess.check_output(['git', 'rev-parse', 'HEAD'], cwd=source, text=True).strip()
    status = subprocess.check_output(['git', 'status', '--porcelain'], cwd=source)
    if head != committed_head or len(committed_head) != 40 or status:
        raise RuntimeError('Cleanup requires the accepted local HEAD and a clean committed source')
    with open_lease(work / '.verification-host.lock') as lease:
        try:
            fcntl.flock(lease, fcntl.LOCK_EX | fcntl.LOCK_NB)
        except BlockingIOError:
            raise RuntimeError('Cleanup refuses an active workspace')
        assert_inactive(work)
        receipt = {'accepted_local_commit': head, 'workspace': str(work), 'state': marker['state'],
                   'source_identity': marker.get('source_identity'), 'lock_sha256': marker.get('lock_sha256'),
                   'result_summary': marker.get('result_summary'), 'raw_workspace_removed': False,
                   'shared_download_caches_removed': False}
        summary.parent.mkdir(parents=True, exist_ok=True)
        parent_before = summary.parent.stat()
        parent_fd = os.open(summary.parent, os.O_RDONLY | os.O_DIRECTORY | os.O_NOFOLLOW | os.O_CLOEXEC)
        try:
            parent_opened = os.fstat(parent_fd)
            if (parent_before.st_dev, parent_before.st_ino) != (parent_opened.st_dev, parent_opened.st_ino):
                raise RuntimeError('Summary parent changed before exclusive creation')
            try:
                descriptor = os.open(summary.name, os.O_WRONLY | os.O_CREAT | os.O_EXCL | os.O_NOFOLLOW | os.O_CLOEXEC,
                                     0o600, dir_fd=parent_fd)
            except FileExistsError as error:
                raise RuntimeError('Summary destination appeared before creation; workspace retained') from error
        finally:
            os.close(parent_fd)
        with os.fdopen(descriptor, 'w', encoding='utf-8') as stream:
            for removed in [False, True]:
                if removed:
                    shutil.rmtree(work)
                    receipt['raw_workspace_removed'] = True
                stream.seek(0)
                stream.write(json.dumps(receipt, indent=2) + '\n')
                stream.truncate()
                stream.flush()
                os.fsync(stream.fileno())
    return receipt


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    sub = parser.add_subparsers(dest='action', required=True)
    clean = sub.add_parser('cleanup', help='After acceptance and local commit, remove one inactive owned workspace')
    clean.add_argument('--work-dir', type=Path, required=True)
    clean.add_argument('--source', type=Path, required=True)
    clean.add_argument('--accepted-commit', required=True)
    clean.add_argument('--summary', type=Path, required=True)
    command = sub.add_parser('command', help='Run one command inside an inherited managed storage environment')
    command.add_argument('--cwd', type=Path, required=True)
    command.add_argument('--log', type=Path, required=True)
    command.add_argument('argv', nargs=argparse.REMAINDER)
    core = sub.add_parser('core', help='Manage the existing no-dev core-consumer shell fixture')
    core.add_argument('--php', required=True)
    core.add_argument('--work-dir', type=Path, required=True)
    core.add_argument('--tooling-dir', type=Path)
    add_storage_arguments(core)
    sweep = sub.add_parser('sweep', help='Manage existing Faker producer workers without changing their comparison protocol')
    sweep.add_argument('--base', type=Path, required=True)
    sweep.add_argument('--head', type=Path, required=True)
    sweep.add_argument('--out', type=Path, required=True)
    sweep.add_argument('--seeds', type=int, required=True)
    sweep.add_argument('--workers', type=int, required=True)
    add_storage_arguments(sweep)
    arguments = parser.parse_args()
    if arguments.action == 'cleanup':
        print(json.dumps(cleanup_committed(arguments.work_dir, arguments.source, arguments.accepted_commit, arguments.summary)))
    elif arguments.action == 'command':
        argv = arguments.argv[1:] if arguments.argv[:1] == ['--'] else arguments.argv
        if not argv:
            parser.error('An actual child command is required')
        print(checked_run(argv, arguments.cwd, os.environ.copy(), arguments.log), end='')
    elif arguments.action == 'core':
        source = Path(__file__).resolve().parents[2]
        php = shutil.which(arguments.php)
        if php is None:
            parser.error('The requested PHP binary is unavailable')
        host = workspace_from_args(arguments, source, arguments.work_dir)
        env = host.environment()
        receipt = host.snapshot()
        if len(receipt) < 882:
            raise RuntimeError('Incomplete core source population')
        from host_source_bridge import runtime_receipt
        runtime = runtime_receipt(source, receipt)
        runtime.pop('composer.json')  # The PHP probe checks exact production requirements separately.
        (host.work / 'runtime-sha256.json').write_text(json.dumps(runtime, sort_keys=True) + '\n')
        manifest = json.loads((source / 'tests/Integration/core/composer.json').read_text())
        manifest['repositories'][0]['url'] = str(host.work / 'package')
        host.qualify({'manifest': manifest, 'arguments': argument_identity(arguments)}, runtime_identity(php, env))
        (host.work / 'composer.json').write_text(json.dumps(manifest, indent=4) + '\n')
        env.update(STDNUM_CORE_STORAGE_READY='1', STDNUM_CORE_REUSE_DEPENDENCIES='1' if host.reuse else '0')
        argv = ['bash', str(source / 'tests/Integration/core/run.sh'), php, str(host.work)]
        if arguments.tooling_dir:
            argv.append(str(arguments.tooling_dir.resolve()))
        checked_run(argv, source, env, host.work / 'core.log')
        probe = json.loads((host.work / 'probe.json').read_text())
        result = {'passed': True, 'php': probe['php'], 'counts': probe['counts'],
                  'production_packages': probe['production_packages'], 'dependency_host_reused': host.reuse}
        (host.work / 'result.json').write_text(json.dumps(result, indent=2) + '\n')
        host.complete(result)
        host.close()
        print(json.dumps(result))
    else:
        if arguments.seeds < 1 or arguments.workers < 1 or arguments.reuse_lock_sha256:
            parser.error('Use positive seeds/workers and a fresh producer workspace; results are never reused')
        source = Path(__file__).resolve().parents[2]
        host = workspace_from_args(arguments, source, arguments.out)
        env = host.environment()
        env['STDNUM_SWEEP_STORAGE_READY'] = '1'
        argv = ['bash', str(source / 'tests/Differential/FakerSweep/run.sh'), str(arguments.base.resolve()),
                str(arguments.head.resolve()), str(host.work), str(arguments.seeds), str(arguments.workers)]
        checked_run(argv, source, env, host.work / 'producer.log')
        result = {'passed': True, 'scope': 'Faker producer processes only', 'paired_comparison_qualified': False,
                  'seeds': arguments.seeds, 'workers': arguments.workers, 'result_reuse': False}
        host.complete_external(result)
        host.close()
        print(json.dumps(result))
