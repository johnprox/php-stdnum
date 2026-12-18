# Release maintenance

## Version and compatibility policy

During 0.x, compatible fixes use patch versions and new capabilities use minor versions. A change to a promised selector, named argument, representation, reason or other documented contract requires a minor release and migration notes. Preserve the supported CNP compatibility spellings and wrappers. [Public API](../reference/api.md) · [Framework support](../guide/compatibility.md)

For a change in issuer rules, identify the exact register, field, issuance period and effective date. Preserve historical formats for their applicable periods. Document examples of both accepted and rejected inputs and the effects on detection and generation. A correction that restores a documented contract can ship as a patch. An intentional narrowing of a supported class needs migration guidance. Agreement with an external validator alone does not establish an issuer rule.

## Select and qualify a candidate

1. Review the [changelog](../../CHANGELOG.md), [platform matrix](../guide/compatibility.md), [coverage](../../IDENTIFIERS.md) and [limitations](../../PROVENANCE.md). Use SemVer 2.0.0. Additive public capabilities are minor changes and compatible fixes are patch changes. Before 1.0, document upgrade steps for breaking minor releases. [Semantic Versioning](https://semver.org/)
2. Agree on a version and date, place the notes under a dated version heading and retain an Unreleased section. Composer derives the version from the Git tag. The release workflow requires a lowercase `v<version>` tag, such as `v0.1.0`.
3. Qualify the exact candidate. Check supported PHP and framework combinations, offline authority corpora, privacy boundaries, generated files and mutation outcomes. Reuse observations only when the code, fixtures, runtime, dependency locks and tools match. The hosted CI workflow must pass on the exact candidate commit; local runs do not replace it. [Maintainer testing guide](testing.md)

## Check the archives

From the root of a clean checkout, set `release_dir` to an empty absolute directory outside the checkout. Run Composer in a fresh copy of the tracked files. A linked worktree has a `.git` file that can expose a local path in an archive. Ignored files can also enter a distribution.

```sh
set -eu
git diff --cached --exit-code HEAD
source_dir=$(mktemp -d "$release_dir/source.XXXXXXXX")
git checkout-index --all --prefix="$source_dir/"
git archive --format=zip -o "$release_dir/php-stdnum.zip" HEAD
(cd "$source_dir" && COMPOSER_ROOT_VERSION=dev-main composer archive --format=zip --dir="$release_dir" --file=composer-dist)
```

Compare member paths and bytes with Git and the [export rules](../../.gitattributes). Verify archive comments and top-level paths. Runtime resources, inventories, Composer metadata, notices and licences must ship. Check that the docs tree, development tools, tests, fixtures, installed dependencies and local configuration are excluded.

Install the exact ZIP into an empty consumer using a local Composer package repository with its checksum and Git reference. Use `--no-dev --prefer-dist`, check platform requirements and verify the installed autoload paths, registry population, validation and generation.

## Publish an approved version

Confirm the private security reporting channel, branch protections and required checks. After maintainer approval, tag the verified commit only when its hosted CI run has passed. Check that the release workflow selected the matching changelog section and verify the published archive, tag and package reference. Repeat the independent consumer check against the published package. [Release workflow](../../.github/workflows/release.yml) · [Packagist publication](https://packagist.org/about)

Packagist already tracks this repository. After each tag, verify the new version and both source and dist references against the tagged commit. If the update is delayed, check the existing webhook delivery before retrying.
