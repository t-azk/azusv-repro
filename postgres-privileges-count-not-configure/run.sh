#!/usr/bin/env bash
# 使い方: ./run.sh [コンテナ名]   （既定: pg-repro。postgres:16 を起動しておく）
set -u
cd "$(dirname "$0")"
C=${1:-pg-repro}
run() { echo; echo "##### $3 (as $1)"; docker exec -i "$C" psql -X -U "$1" -d "$2" -f - < "$3"; }
run postgres  postgres 01_setup.sql
run app_owner demo     02_schema.sql
run web_guest demo     03_guest.sql
run app_rw    demo     04_rw.sql
run app_owner demo     05_snapshot.sql
run app_owner demo     06_revoke.sql
