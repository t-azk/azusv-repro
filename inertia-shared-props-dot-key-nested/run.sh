#!/usr/bin/env bash
# Inertia のリクエストとして /items を取り、サーバーが返す page オブジェクトの props を印字する
set -u
cd "$(dirname "$0")"
docker run --rm --user "$(id -u):$(id -g)" -e HOME=/tmp -v "$PWD/app:/app" -w /app inertia-dot-key-repro \
  php artisan test --filter DotKeyPropsTest 2>&1 | grep -E '^---|^[{}]|^\s+[{}"\[]|Tests:|FAIL|Error' | cut -c1-200
