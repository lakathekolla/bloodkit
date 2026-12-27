#!/bin/sh
# Disposable real Laravel application. Needs Composer, PHP and network access.
set -eu
root=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
version="${1:-^12.0}"
case "$version" in '^12.0'|'^13.0') ;; *) echo 'Use ^12.0 or ^13.0' >&2; exit 2 ;; esac
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT HUP INT TERM
export APP_ENV=testing
BLOOD_DRIVER="${BLOOD_DRIVER:-php}"
export BLOOD_DRIVER
composer create-project laravel/laravel "$tmp/app" "$version" --no-interaction --no-dev --no-scripts --prefer-dist
cd "$tmp/app"
repo=$(php -r 'echo json_encode(["type"=>"path","url"=>$argv[1],"options"=>["versions"=>["lakruonex/blood-core"=>"dev-main"],"symlink"=>false]], JSON_THROW_ON_ERROR);' "$root")
composer config repositories.bloodkit --json "$repo"
composer require lakruonex/blood-core:dev-main --no-interaction --update-no-dev --no-scripts
php artisan package:discover --ansi
php artisan vendor:publish --tag=blood-config --force --ansi
php "$root/tests/laravel-integration.php"
php artisan config:cache
php "$root/tests/laravel-integration.php"
