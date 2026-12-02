#!/usr/bin/env bash
# 記事の 4 通り: 採点 v1 / v2 × 測定環境が正常 / 故障（DB_HOST が空）
set -u
cd "$(dirname "$0")"
R=(docker run --rm --user "$(id -u):$(id -g)" -e HOME=/tmp -v "$PWD:/work" -w /work mutation-false-red-repro)
echo "##### 1. 正常な環境 / v1（終了コード ≠ 0 なら検出）"; "${R[@]}" env DB_HOST=db bash judge-v1.sh
echo "##### 2. 正常な環境 / v2（基準測定つき）";             "${R[@]}" env DB_HOST=db bash judge-v2.sh
echo "##### 3. 故障した環境（DB_HOST が空）/ v1";              "${R[@]}" env DB_HOST= bash judge-v1.sh
echo "##### 4. 故障した環境（DB_HOST が空）/ v2";              "${R[@]}" env DB_HOST= bash judge-v2.sh

exit 0
