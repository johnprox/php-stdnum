#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Install and test a real isolated Laravel application, HTTP FormRequests and SQLite Eloquent.

python3 tests/Integration/laravel/run.py --work-dir=/data/verification/session/laravel12 \
    --framework=12 --php=php8.3
An optional --cached-repository selects a local Composer repository with networking disabled.
"""

import argparse
import hashlib
import json
import os
import re
from pathlib import Path
import shutil
import subprocess
import sys
import xml.etree.ElementTree as ET

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from verification_storage import add_storage_arguments, argument_identity, checked_run, runtime_identity, workspace_from_args
from composer_mirror import configure_repository
from host_source_bridge import complete_application_host, host_test_counts, verify_installed_runtime


def run(command, cwd, environment, logfile):
    return checked_run(command, cwd, environment, logfile)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--processes", type=int, default=28, metavar="N", help="Number of parallel test workers")
    parser.add_argument("--work-dir", type=Path, required=True)
    parser.add_argument("--framework", choices=["11", "12", "13"], default="12")
    parser.add_argument("--framework-version", help="Compatible framework constraint within --framework, for lower/current API checks.")
    parser.add_argument("--prefer-lowest", action="store_true", help="Resolve the lowest available compatible dependency graph.")
    parser.add_argument("--console-version", help="Explicit compatible Symfony Console constraint for historical Laravel hosts.")
    parser.add_argument("--fakerphp", choices=["1.24.0", "1.24.1"], help="Install the exact optional FakerPHP version and exercise the real Eloquent factory.")
    parser.add_argument("--php", default="php")
    parser.add_argument("--cached-repository", type=Path)
    parser.add_argument("--repository-url", help="Qualified loopback dependency transport repository")
    add_storage_arguments(parser)
    args = parser.parse_args()
    if args.processes < 1:
        parser.error("--processes must be positive")
    if args.cached_repository and args.repository_url:
        parser.error("Choose one explicit dependency repository")
    source = Path(__file__).resolve().parents[3]
    work = args.work_dir.resolve()
    storage = workspace_from_args(args, source, work)
    environment = storage.environment()
    environment.update(COMPOSER_AUTH='{}', COMPOSER_HOME=str(work / 'composer-home'))
    package = work / "package"
    receipt = storage.snapshot()
    if len(receipt) < 882:
        raise RuntimeError("Incomplete source population.")
    (work / "source-sha256.json").write_text(json.dumps(receipt, indent=2) + "\n")
    php, composer = shutil.which(args.php), shutil.which("composer")
    if not php or not composer:
        raise RuntimeError("PHP and Composer are required.")
    version = subprocess.check_output([php, "-r", "echo PHP_VERSION;"], env=environment, text=True)
    manifest = json.loads((package / "tests/Integration/laravel/composer.json").read_text())
    framework_pin = args.framework_version if args.framework_version and re.fullmatch(r"[0-9]+\.[0-9]+\.[0-9]+", args.framework_version) else None
    framework_constraint = "^" + args.framework + ".0" if framework_pin else args.framework_version or "^" + args.framework + ".0"
    manifest["require"]["laravel/framework"] = framework_constraint
    if args.fakerphp:
        manifest["require-dev"]["fakerphp/faker"] = "~1.24.0"
    if args.console_version:
        manifest["require"]["symfony/console"] = args.console_version
    manifest["require"]["php-stdnum/php-stdnum"] = "dev-local"
    manifest["repositories"][0] = {"type": "path", "url": str(package), "options": {"symlink": False, "versions": {"php-stdnum/php-stdnum": "dev-local"}}}
    manifest["config"]["platform"] = {"php": version}
    if args.cached_repository:
        manifest["repositories"].extend([{"type": "composer", "url": args.cached_repository.resolve().as_uri()}, {"packagist.org": False}])
    if args.repository_url:
        configure_repository(manifest, args.repository_url)
        environment.pop("COMPOSER_DISABLE_NETWORK", None)
    shim = work / "php-bin"
    environment["STDNUM_APP_AUTOLOAD"] = str(work / "vendor/autoload.php")
    environment["STDNUM_APP_VENDOR"] = str(work / "vendor")
    environment["STDNUM_SOURCE_ROOT"] = str(package)
    environment["COMPOSER_MIRROR_PATH_REPOS"] = "1"
    environment["COMPOSER_HOME"] = str(work / "composer-home")
    if args.cached_repository:
        environment["COMPOSER_DISABLE_NETWORK"] = "1"
    storage.qualify({'manifest': manifest, 'arguments': argument_identity(args)}, runtime_identity(php, environment))
    shim.mkdir(exist_ok=True)
    if (shim / "php").is_symlink():
        (shim / "php").unlink()
    (shim / "php").symlink_to(php)
    environment["PATH"] = str(shim) + os.pathsep + environment.get("PATH", "")
    (work / "composer.json").write_text(json.dumps(manifest, indent=4) + "\n")
    resolution = [php, composer, "update", "--prefer-dist", "--no-scripts", "--no-progress", "--no-interaction"]
    if args.prefer_lowest:
        resolution.append("--prefer-lowest")
    if framework_pin:
        resolution.append("--with=laravel/framework:" + framework_pin)
    if args.fakerphp:
        resolution.append("--with=fakerphp/faker:" + args.fakerphp)
    if not storage.reuse:
        run(resolution, work, environment, work / "install.log")
    installed = work / "vendor/php-stdnum/php-stdnum"
    production = len(verify_installed_runtime(source, package, installed, receipt))
    probe = 'require "vendor/autoload.php"; foreach (Stdnum\\Registry\\Registry::all() as $e) { $f=realpath((new ReflectionClass($e["class"]))->getFileName()); if (!str_starts_with($f,realpath("vendor/php-stdnum/php-stdnum/src")."/")) { throw new RuntimeException("Wrong source tree"); } } echo count(Stdnum\\Registry\\Registry::all());'
    loaded = subprocess.check_output([php, "-r", probe], cwd=work, env=environment, text=True)
    if int(loaded) <= 0 or production == 0:
        raise RuntimeError("Incomplete runtime source population.")
    fixture = package / "tests/Integration/laravel"
    configuration = work / "phpunit.xml"
    xml = ET.parse(fixture / "phpunit.xml")
    xml.getroot().set("bootstrap", str(fixture / "bootstrap.php"))
    xml.getroot().set("cacheDirectory", str(work / "phpunit-cache"))
    if args.fakerphp:
        ET.SubElement(xml.find("testsuites/testsuite"), "file").text = "FakerFactorySuite.php"
    for file in xml.getroot().iter("file"):
        file.text = str(fixture / file.text)
    xml.write(configuration, encoding="utf-8", xml_declaration=True)
    run([php, str(work / "vendor/bin/paratest"), "-p", str(args.processes), "-c", str(configuration), "--log-junit=" + str(work / "junit.xml")], work, environment, work / "application.log")
    counts = host_test_counts(work / "junit.xml", xml)
    # Analyze against this actual framework major, without loading optional Symfony glue.
    analysis = "parameters:\n    level: max\n    paths:\n        - vendor/php-stdnum/php-stdnum/src/Laravel\n        - vendor/php-stdnum/php-stdnum/src/RO/Cnp/Laravel\n    tmpDir: phpstan-cache\n"
    (work / "phpstan.neon").write_text(analysis)
    run([php, str(work / "vendor/bin/phpstan"), "analyse", "--no-progress", "--memory-limit=1G"], work, environment, work / "phpstan.log")
    run([php, composer, "validate", "--strict"], work, environment, work / "validate.log")
    run([php, composer, "check-platform-reqs"], work, environment, work / "platform.log")
    for relative, expected in receipt.items():
        if hashlib.sha256((package / relative).read_bytes()).hexdigest() != expected:
            raise RuntimeError(f"Tested source changed: {relative}")
    packages = json.loads((work / "vendor/composer/installed.json").read_text())["packages"]
    versions = {p["name"]: p["version"] for p in packages}
    actual_major = versions["laravel/framework"].lstrip("v").split(".")[0]
    if args.fakerphp and versions["fakerphp/faker"].lstrip("v") != args.fakerphp:
        raise RuntimeError("The installed FakerPHP version differs from the selected release.")
    if framework_pin and versions["laravel/framework"].lstrip("v") != framework_pin:
        raise RuntimeError("The installed Laravel version differs from the selected release.")
    if actual_major != args.framework:
        raise RuntimeError("The selected framework constraint resolved a different major.")
    inventory = [{key: package.get(key) for key in ["name", "version", "require", "source", "dist"]} for package in packages]
    (work / "dependencies.json").write_text(json.dumps(inventory, indent=2) + "\n")
    source_identity = hashlib.sha256(json.dumps(receipt, sort_keys=True).encode()).hexdigest()
    result = {"php": version, "php_binary": str(Path(php).resolve()), "laravel": versions["laravel/framework"], "framework_constraint": framework_constraint, "console_constraint": args.console_version, "prefer_lowest": args.prefer_lowest, "resolution_command": resolution, "lock_sha256": hashlib.sha256((work / "composer.lock").read_bytes()).hexdigest(), "dependencies": versions, "source_sha256": source_identity, "counts": counts, "source_files": len(receipt), "production_files": production, "types": int(loaded), "sqlite": True, "source": str(installed / "src"), "phpstan": "passed", "platform": "passed", "composer_strict": "passed", "features": ["discovery", "discovery-opt-out", "manual-provider-file", "legacy-coexistence", "validation", "form-request-http", "eloquent-sqlite", "http-resource", "en-ro", "privacy-traces"]}
    (work / "result.json").write_text(json.dumps(result, indent=2) + "\n")
    complete_application_host(storage, result, receipt)
    storage.close()
    print(json.dumps(result))


if __name__ == "__main__":
    try:
        main()
    except (RuntimeError, subprocess.CalledProcessError) as error:
        print(error, file=sys.stderr)
        sys.exit(1)
