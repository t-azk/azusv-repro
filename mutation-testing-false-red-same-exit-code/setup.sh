#!/usr/bin/env bash
# 1 回だけ流す: イメージを作り、PHPUnit を入れる
set -eu
cd "$(dirname "$0")"
docker build -q -t mutation-false-red-repro . >/dev/null
docker run --rm --user "$(id -u):$(id -g)" -e HOME=/tmp -v "$PWD/app:/app" -w /app mutation-false-red-repro composer install --quiet --no-interaction
echo "setup done: $(docker run --rm -v "$PWD/app:/app" -w /app mutation-false-red-repro vendor/bin/phpunit --version)"
