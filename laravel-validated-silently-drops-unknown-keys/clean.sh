#!/usr/bin/env bash
# 片付け: イメージと作った Laravel を消す
cd "$(dirname "$0")"
docker rmi laravel-unknown-keys-repro 2>/dev/null
rm -rf app
