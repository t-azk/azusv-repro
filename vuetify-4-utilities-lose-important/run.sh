#!/usr/bin/env bash
# 3 系と 4 系でテストと集計を流し、結果を results/<日付>.md に書く
set -u
cd "$(dirname "$0")"
export NO_COLOR=1
OUT="results/$(date +%F).md"
mkdir -p results
{
  echo "# 測定記録 $(date +%F)"
  echo
  echo "node $(node -v) / $(uname -s)"
  echo
  echo '## v3/ と v4/ の違い'
  echo '```'
  diff -r -x node_modules -x dist -x package-lock.json v3 v4
  echo '```'
  for d in v3 v4; do
    echo
    echo "## $d: npm test（実際の Chromium）"
    echo '```'
    (cd "$d" && npm test 2>&1) | grep -v '^npm warn' | sed -E -e "s#$PWD#<repo>#g" -e 's/ [0-9]+ms$//' -e '/Start at|Duration/d' -e '/Files in the public directory|Instead of \/public\//d'
    echo '```'
  done
  for d in v3 v4; do
    echo
    echo "## $d: ビルドしたアプリを Chromium で開いた値"
    echo '```'
    (cd "$d" && npm run build > build.log 2>&1; echo "ビルドのログで warn を含む行（npm 自身の行を除く）: $(grep -v '^npm warn' build.log | grep -i -c warn)"; rm -f build.log; node ../scripts/measure-built.mjs 2>&1)
    echo '```'
  done
  echo
  echo '## ビルドした CSS の集計'
  echo '```'
  bash scripts/count-important.sh
  echo '```'
} > "$OUT"
echo "wrote $OUT"
