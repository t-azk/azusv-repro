#!/usr/bin/env bash
# 記事の表を流す。各行は メソッド URL [送った本文] => HTTP ステータス 応答
set -u
cd "$(dirname "$0")"
docker run --rm --user "$(id -u):$(id -g)" -e HOME=/tmp -v "$PWD/app:/app" -w /app laravel-unknown-keys-repro \
  php artisan test --filter UnknownKeysTest 2>&1 | grep -E '^---|Tests:|FAIL|Error' | cut -c1-240
