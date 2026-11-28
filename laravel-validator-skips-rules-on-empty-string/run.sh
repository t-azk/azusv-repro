#!/usr/bin/env bash
# 表の 3 通りを流す。各行は テスト → ルール / 既存値 / 送った値 => HTTP ステータス と中身
set -u
cd "$(dirname "$0")"
docker start pg-lara-repro >/dev/null
R="docker run --rm --user $(id -u):$(id -g) -e HOME=/tmp -v $PWD/app:/app -w /app --network repro-net"
pick() {  # 結果の行だけ出す。結果が 1 行も無ければ（DB に繋がらない等）生の出力の末尾を出す
  local out; out=$(cat)
  if grep -qE "=> [0-9]{3}" <<<"$out"; then grep -E "^---|=> [0-9]{3}" <<<"$out" | cut -c1-200; else echo "(結果の行が無い。生の出力の末尾)"; tail -n 15 <<<"$out"; fi
}
echo "##### 1. 既定（ConvertEmptyStringsToNull あり）"
$R laravel-empty-string-repro php artisan test --filter EmptyStringTest 2>&1 | pick
echo "##### 2. ConvertEmptyStringsToNull を外す（REPRO_REMOVE=1）"
$R -e REPRO_REMOVE=1 laravel-empty-string-repro php artisan test --filter EmptyStringTest 2>&1 | pick
echo "##### 3. 参考: 同じものを SQLite で流すと 500 が 1 つも出ない"
$R -e REPRO_REMOVE=1 -e DB_CONNECTION=sqlite -e DB_DATABASE=/tmp/repro.sqlite laravel-empty-string-repro sh -c 'touch /tmp/repro.sqlite && php artisan test --filter EmptyStringTest' 2>&1 | pick
