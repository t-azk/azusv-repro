#!/usr/bin/env bash
# 使い方: ./run.sh   （Docker の composer:2 と php:8.3-cli を使う。ローカルに PHP は要らない）
set -u
cd "$(dirname "$0")"
U="--rm --user $(id -u):$(id -g) -e HOME=/tmp -v $PWD:/app -w /app"
docker run $U composer:2 install --no-interaction --quiet
echo "##### 違反サンプル（exit 1 が正しい）"
docker run $U php:8.3-cli php check.php samples/ItemAction.php; echo "exit=$?"
echo "##### 直した版（exit 0）"
docker run $U php:8.3-cli php check.php samples/ItemActionFixed.php; echo "exit=$?"
echo "##### テスト"
docker run $U php:8.3-cli vendor/bin/phpunit
