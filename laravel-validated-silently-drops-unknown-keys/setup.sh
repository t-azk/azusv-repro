#!/usr/bin/env bash
# 1 回だけ流す: イメージを作り、Laravel を作って overlay/ を上書きする（DB は使わない）
set -eu
cd "$(dirname "$0")"
docker build -q -t laravel-unknown-keys-repro . >/dev/null
R="docker run --rm --user $(id -u):$(id -g) -e HOME=/tmp -v $PWD:/work -w /work laravel-unknown-keys-repro"
[ -d app ] || $R composer create-project --no-interaction --quiet laravel/laravel:^13.0 app
cp -r overlay/. app/
$R sh -c 'cd app && cp -n .env.example .env && php artisan key:generate --force --quiet'
echo "setup done: $(grep -o '"version": "v13[^"]*"' app/composer.lock | head -1 | sed 's/"version": //') (laravel/framework)"
