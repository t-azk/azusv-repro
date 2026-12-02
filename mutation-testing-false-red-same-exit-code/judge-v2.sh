#!/usr/bin/env bash
# 直した採点: 先に無変異で基準を測り、緑でなければ ERROR で中止。結果は DETECTED / MISSED / ERROR の 3 値で、実行数も基準と突き合わせる
set -u
cd "$(dirname "$0")/app"
# 途中で止まっても変異したままにしない（.orig があれば元に戻す）
trap 'for o in src/*.orig; do [ -f "$o" ] && mv -f "$o" "${o%.orig}"; done' EXIT
run() { out=$(vendor/bin/phpunit 2>&1); rc=$?; tests=$(printf '%s' "$out" | grep -oE 'OK \([0-9]+ tests?|Tests: [0-9]+' | grep -oE '[0-9]+' | head -1); fails=$(printf '%s' "$out" | grep -oE 'Failures: [0-9]+' | grep -oE '[0-9]+'); errors=$(printf '%s' "$out" | grep -oE 'Errors: [0-9]+' | grep -oE '[0-9]+'); }
run
if [ "$rc" -ne 0 ] || [ -z "$tests" ]; then echo "baseline: ERROR (exit $rc, tests=${tests:-?}, failures=${fails:-?}, errors=${errors:-?}) -> ものさしの故障。中止"; echo "v2 summary: DETECTED 0/0, ERROR 1 (baseline)"; exit 2; fi
base=$tests; echo "baseline: GREEN ($base tests, exit 0)"
detected=0; errored=0; total=0
while IFS='|' read -r file from to; do
  total=$((total+1))
  hits=$(grep -oF -- "$from" "$file" | wc -l)
  if [ "$hits" -ne 1 ]; then echo "mutation $total: ERROR (anchor matched $hits times, nothing mutated)"; errored=$((errored+1)); continue; fi
  cp "$file" "$file.orig"
  sed -i "s|$(printf '%s' "$from" | sed 's/[][\.*^$/|]/\\&/g')|$(printf '%s' "$to" | sed 's/[&|]/\\&/g')|" "$file"
  run
  mv "$file.orig" "$file"
  if [ "$rc" -eq 0 ]; then echo "mutation $total: MISSED (exit 0, $tests tests)"
  elif [ "${tests:-0}" = "$base" ] && [ "${fails:-0}" -gt 0 ] && [ "${errors:-0}" -eq 0 ]; then echo "mutation $total: DETECTED (exit $rc, failures=$fails of $tests)"; detected=$((detected+1))
  else echo "mutation $total: ERROR (exit $rc, tests=${tests:-?} vs baseline $base, failures=${fails:-0}, errors=${errors:-0})"; errored=$((errored+1)); fi
done < ../mutations/list.txt
run; [ "$rc" -eq 0 ] && after=GREEN || after="ERROR (exit $rc)"
echo "baseline after: $after"
echo "v2 summary: DETECTED $detected/$total, ERROR $errored"
[ "$errored" -eq 0 ] && [ "$after" = GREEN ]
