#!/bin/sh
# npm audit（全部）→ npm audit --omit=dev（0 件になる）→ vite build --sourcemap → バンドルに入ったパッケージと検出の突き合わせ。
# 使い方: npm ci --ignore-scripts && ./run.sh
set -eu
cd "$(dirname "$0")"

echo "== npm audit"
# 検出があると npm audit は終了コード 1 で終わる。それだけ許し、通信失敗などはそのまま止める
out=$(npm audit 2>&1) || [ $? -eq 1 ] || { printf '%s\n' "$out" >&2; exit 1; }
printf '%s\n' "$out" | tail -n 4

echo "== npm audit --omit=dev"
out=$(npm audit --omit=dev 2>&1) || [ $? -eq 1 ] || { printf '%s\n' "$out" >&2; exit 1; }
printf '%s\n' "$out"

echo "== vite build --sourcemap"
out=$(npm run build --silent 2>&1) || { printf '%s\n' "$out" >&2; exit 1; }
printf '%s\n' "$out" | grep -E '^dist/'

echo "== count-bundled.mjs"
node count-bundled.mjs
