#!/usr/bin/env bash
# SPDX-License-Identifier: MIT
# Run from the library root. Leave existing locks intact.
set -eu

major=${1:?Expected an Illuminate major version}
components=(contracts support translation validation)
options=(--no-interaction --no-progress --prefer-dist)

if [[ -f composer.lock ]]; then
    composer install "${options[@]}"
else
    constraints=()
    for component in "${components[@]}"; do
        constraints+=(--with "illuminate/$component:^$major.0")
    done
    composer update "${options[@]}" "${constraints[@]}"
fi

php -- "$major" "${components[@]}" <<'PHP'
<?php
require "vendor/autoload.php";
foreach (array_slice($argv, 2) as $component) {
    $package = "illuminate/".$component;
    $version = Composer\InstalledVersions::getVersion($package);
    if (!str_starts_with($version ?? "", $argv[1].".")) {
        throw new RuntimeException("Expected $package $argv[1].x, found ".($version ?? "no version"));
    }
    echo "$package $version\n";
}
PHP
