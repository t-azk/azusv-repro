#!/bin/sh
# 作ったイメージと、このリポジトリの Dockerfile が作ったキャッシュマウントを消す（他のキャッシュマウントも消えるので注意）
docker image rm -f no-cache-repro >/dev/null 2>&1 || true
docker builder prune --filter type=exec.cachemount -f
