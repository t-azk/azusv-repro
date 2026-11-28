#!/usr/bin/env bash
# 片付け: コンテナ・ネットワーク・イメージ・作った Laravel を消す
cd "$(dirname "$0")"
docker rm -f pg-lara-repro 2>/dev/null; docker network rm repro-net 2>/dev/null; docker rmi laravel-empty-string-repro 2>/dev/null
rm -rf app
