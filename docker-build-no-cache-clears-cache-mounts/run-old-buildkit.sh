#!/bin/sh
# 古い版の BuildKit を docker-container ドライバで立てて、run.sh とほぼ同じ順（通常ビルドは 1 回）に流す。終わったらビルダーは消す。
# 使い方: ./run-old-buildkit.sh v0.12.5 [Dockerfile.mode]
set -eu
cd "$(dirname "$0")"
VER=${1:?BuildKit の版（例: v0.12.5）}
DF=${2:-Dockerfile}
NAME="no-cache-repro-$(echo "$VER" | tr . -)"
docker buildx rm "$NAME" >/dev/null 2>&1 || true
docker buildx create --name "$NAME" --driver docker-container --driver-opt "image=moby/buildkit:$VER" >/dev/null
trap 'docker buildx rm "$NAME" >/dev/null 2>&1 || true' EXIT
build() {
  out=$(docker buildx build --builder "$NAME" -f "$DF" "$@" --progress=plain -o type=cacheonly . 2>&1) \
    || { printf '%s\n' "$out" >&2; echo "(ビルド失敗)"; return 1; }
  printf '%s\n' "$out" | grep -E '^#[0-9]+ [0-9.]+ CACHE (HIT|MISS)' || echo "(RUN が実行されなかった)"
}
docker buildx inspect "$NAME" --bootstrap >/dev/null
echo "BuildKit: $(docker buildx inspect "$NAME" | grep 'BuildKit version')"
echo "== 1: --no-cache";            build --no-cache
echo "== 2: --no-cache";            build --no-cache
echo "== 3: --build-arg BUST=<時刻>（通常ビルド。レイヤーキャッシュだけ外す）"; build --build-arg "BUST=$(date +%s)"
echo "== 4: --no-cache";            build --no-cache
