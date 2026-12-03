#!/usr/bin/env bash
# 1 回だけ流す: イメージを作り、Laravel と inertia-laravel を入れて overlay/ を上書きする（DB・Node は使わない）
set -eu
cd "$(dirname "$0")"
docker build -q -t inertia-dot-key-repro . >/dev/null
R=(docker run --rm --user "$(id -u):$(id -g)" -e HOME=/tmp -v "$PWD:/work" -w /work inertia-dot-key-repro)
[ -d app ] || "${R[@]}" sh -c 'composer create-project --no-interaction --quiet laravel/laravel:^13.0 app && cd app && composer require --quiet --no-interaction inertiajs/inertia-laravel:^2.0'
cp -r overlay/. app/
"${R[@]}" sh -c 'cd app && cp -n .env.example .env && php artisan key:generate --force --quiet'
echo "setup done: inertia-laravel $(grep -A2 '"name": "inertiajs/inertia-laravel"' app/composer.lock | grep -o 'v2[^"]*') / laravel/framework $(grep -A2 '"name": "laravel/framework"' app/composer.lock | grep -o 'v13[^"]*')"
