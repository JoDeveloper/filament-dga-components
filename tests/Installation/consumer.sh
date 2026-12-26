#!/usr/bin/env bash
set -euo pipefail

case "${1:-}" in
    12|13) laravel=$1 ;;
    *) echo 'Usage: bash tests/Installation/consumer.sh 12|13' >&2; exit 2 ;;
esac

cd "$(dirname "$0")/../.."
source_root=$PWD
work=$(mktemp -d)
trap 'rm -rf -- "$work"' EXIT

# Exercise the files GitHub ships, without access to the package's dev autoloader.
git archive --format=zip --output="$work/package.zip" HEAD
php scripts/check-archive.php "$work/package.zip"
unzip -q "$work/package.zip" -d "$work/package"
cd "$work"
composer create-project --no-interaction --prefer-dist --no-install --no-scripts \
    "laravel/laravel:^${laravel}.0" app
cd app
cp .env.example .env
composer config --json repositories.filament-dga \
    '{"type":"path","url":"../package","options":{"symlink":false,"versions":{"filament-dga/filament-dga-components":"dev-main"}}}'
composer require --no-interaction --no-progress --prefer-dist --update-no-dev \
    'filament-dga/filament-dga-components:dev-main'
php artisan key:generate
php artisan package:discover
php artisan filament-dga:install --no-interaction
php artisan config:cache
php artisan view:cache
php "$source_root/tests/Installation/check.php"
