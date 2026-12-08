#!/bin/sh
# 既定のビルダーで、--no-cache を 2 回 → 通常ビルド（ARG を毎回変えてレイヤーキャッシュだけ外す）→ --no-cache の順に流す。
# 使い方: ./run.sh            （Dockerfile）
#         ./run.sh Dockerfile.mode （mode=0755 付きのキャッシュマウント）
set -eu
cd "$(dirname "$0")"
DF=${1:-Dockerfile}
build() {
  out=$(docker build -f "$DF" "$@" --progress=plain -t no-cache-repro . 2>&1) \
    || { printf '%s\n' "$out" >&2; echo "(ビルド失敗)"; return 1; }
  printf '%s\n' "$out" | grep -E '^#[0-9]+ [0-9.]+ CACHE (HIT|MISS)' || echo "(RUN が実行されなかった)"
}
echo "BuildKit: $(docker buildx inspect --bootstrap 2>/dev/null | grep 'BuildKit version' | head -1)"
echo "== 1: --no-cache";            build --no-cache
echo "== 2: --no-cache";            build --no-cache
echo "== 3: --build-arg BUST=<時刻>-1（通常ビルド。レイヤーキャッシュだけ外す）"; build --build-arg "BUST=$(date +%s)-1"
echo "== 4: --build-arg BUST=<時刻>-2（通常ビルド）"; build --build-arg "BUST=$(date +%s)-2"
echo "== 5: --no-cache";            build --no-cache
echo "== cache mount records (docker buildx du --filter type=exec.cachemount)"
docker buildx du --filter type=exec.cachemount 2>/dev/null | tail -n +2 | head -5
