# Release maintenance

## Version and compatibility policy

The planned first release is **0.1.0**. During 0.x, compatible fixes use patch versions and new capabilities use minor versions. A change to a promised selector, named argument, representation, reason or other documented contract requires a minor release and migration notes. Preserve the supported CNP compatibility spellings and wrappers. [Public API](../reference/api.md) · [Framework support](../guide/compatibility.md)

For a change in issuer rules, identify the exact register, field, issuance period and effective date. Preserve historical formats for their applicable periods. Document examples of both accepted and rejected inputs and the effects on detection and generation. A correction that restores a documented contract can ship as a patch. An intentional narrowing of a supported class needs migration guidance. Agreement with an external validator alone does not establish an issuer rule.

## Select and qualify a candidate

1. Review the [changelog](../../CHANGELOG.md), [platform matrix](../guide/compatibility.md), [coverage](../../IDENTIFIERS.md) and [limitations](../../PROVENANCE.md). Use SemVer 2.0.0. Additive public capabilities are minor changes and compatible fixes are patch changes. Before 1.0, document upgrade steps for breaking minor releases. [Semantic Versioning](https://semver.org/)
2. Agree on a version and date, place the notes under a dated version heading and retain an Unreleased section. Composer derives the version from the Git tag. The release workflow requires a lowercase `v<version>` tag, such as `v0.1.0`.
3. Qualify the exact candidate. Check supported PHP and framework combinations, offline authority corpora, privacy boundaries, generated files and mutation outcomes. Reuse observations only when the code, fixtures, runtime, dependency locks and tools match. The hosted CI workflow must pass on the exact candidate commit; local runs do not replace it. [Maintainer testing guide](testing.md)

## Check the archives

Choose a new, empty output directory outside the clean checkout. Build the Composer ZIP from an export of the same tracked index, including its export rules. Never archive a developer directory directly. Even a clean linked worktree has a plain-text `.git` pointer and may contain ignored local files.

```sh
set -eu
test -z "$(git status --porcelain --untracked-files=all)"
commit=$(git rev-parse --verify HEAD)
test "$(git write-tree)" = "$(git rev-parse "$commit^{tree}")"
release_dir=$(mktemp -d)
mkdir "$release_dir/source"
git checkout-index --all --prefix="$release_dir/source/"
git archive --format=zip -o "$release_dir/php-stdnum.zip" "$commit"
(cd "$release_dir/source" && composer --no-plugins archive --format=zip --dir="$release_dir" --file=composer-dist)
python3 - "$release_dir" "$commit" <<'PY'
import hashlib, pathlib, sys, zipfile

def contents(archive):
    files = {}
    for entry in archive.infolist():
        name = entry.filename
        parts = name.split('/')
        if parts[0] in {'docs', 'tests', 'vendor', 'build', 'bin', 'translations'} or any(
                p in {'.git', '..'} or p.startswith('.env') for p in parts) or name.startswith('/'):
            raise SystemExit(f'Unexpected path {name}')
        if entry.is_dir():
            continue
        if name in files:
            raise SystemExit(f'Duplicate member {name}')
        files[name] = hashlib.sha256(archive.read(entry)).digest()
    return files

root = pathlib.Path(sys.argv[1])
with zipfile.ZipFile(root / 'php-stdnum.zip') as git, zipfile.ZipFile(root / 'composer-dist.zip') as composer:
    if git.comment != sys.argv[2].encode() or contents(git) != contents(composer):
        raise SystemExit('Wrong Git reference or different distribution contents')
PY
```

Compare member paths and bytes with Git and the [export rules](../../.gitattributes). Verify archive comments and top-level paths. Runtime resources, inventories, Composer metadata, notices and licences must ship. Check that the docs tree, development tools, tests, fixtures, installed dependencies and local configuration are excluded.

Install the exact ZIP into an empty consumer using a local Composer package repository with its checksum and Git reference. Use `--no-dev --prefer-dist`, check platform requirements and verify the installed autoload paths, registry population, validation and generation.

## Publish an approved version

Confirm the private security reporting channel, branch protections and required checks. After maintainer approval, tag the verified commit only when its hosted CI run has passed. Check that the release workflow selected the matching changelog section and verify the published archive, tag and package reference. Repeat the independent consumer check against the published package. [Release workflow](../../.github/workflows/release.yml) · [Packagist publication](https://packagist.org/about)

For the first release, log in to Packagist with the maintainer account, choose Submit and enter the public HTTPS repository URL. Packagist takes the package name from `composer.json` and the versions from the Git tags. To update the package automatically, log in to Packagist through GitHub so that it can set up its hook, or add a GitHub webhook with the payload URL `https://packagist.org/api/github?username=<packagist-user>`, content type `application/json`, the Packagist API token as secret and the push event. After each tag, check that the package page lists the new version.
