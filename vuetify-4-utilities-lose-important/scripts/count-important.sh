#!/usr/bin/env bash
# ビルドした CSS の !important の数と、.d-flex / .mb-4 の規則を版ごとに出す
set -eu
cd "$(dirname "$0")/.."
for d in v3 v4; do
  (cd "$d" && rm -rf dist && npm run build >/dev/null 2>&1)
  echo "== $d (vuetify $(node -p "require('./$d/node_modules/vuetify/package.json').version"))"
  echo "!important の数（自分の CSS の 1 個を含む）: $(grep -o '!important' "$d"/dist/assets/*.css | wc -l)"
  grep -o -E '\.(d-flex|mb-4)\{[^}]*\}' "$d"/dist/assets/*.css | sort -u
  echo "ユーティリティのレイヤー（@layer vuetify-utilities）の中で !important が残っているセレクタ:"
  node scripts/important-in-utilities.mjs "$d"
done
