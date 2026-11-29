#!/usr/bin/env bash
# 使い方: ./run.sh   （Docker の composer:2 と php:8.3-cli を使う。ローカルに PHP は要らない）
set -eu
cd "$(dirname "$0")"
U="--rm --user $(id -u):$(id -g) -e HOME=/tmp -v $PWD:/app -w /app"
docker run $U composer:2 install --no-interaction --quiet
docker run $U php:8.3-cli vendor/bin/phpunit --testdox
