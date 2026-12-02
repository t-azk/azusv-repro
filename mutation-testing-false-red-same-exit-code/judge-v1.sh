#!/usr/bin/env bash
# 当初の採点: 変異を当てて phpunit を回し、終了コードが 0 以外なら「検出」。それ以外は何も見ない
set -u
cd "$(dirname "$0")/app"
# 途中で止まっても変異したままにしない（.orig があれば元に戻す）
trap 'for o in src/*.orig; do [ -f "$o" ] && mv -f "$o" "${o%.orig}"; done' EXIT
detected=0; total=0
while IFS='|' read -r file from to; do
  total=$((total+1))
  cp "$file" "$file.orig"
  sed -i "s|$(printf '%s' "$from" | sed 's/[][\.*^$/|]/\\&/g')|$(printf '%s' "$to" | sed 's/[&|]/\\&/g')|" "$file"
  vendor/bin/phpunit >/dev/null 2>&1; rc=$?
  mv "$file.orig" "$file"
  if [ "$rc" -ne 0 ]; then echo "mutation $total: DETECTED (exit $rc)"; detected=$((detected+1)); else echo "mutation $total: MISSED (exit 0)"; fi
done < ../mutations/list.txt
echo "v1 summary: DETECTED $detected/$total"
