#!/usr/bin/env bash
# 1 回だけ流す: イメージを作り、PostgreSQL を起動し、Laravel を作って overlay/ を上書きする
set -eu
cd "$(dirname "$0")"
docker build -q -t laravel-empty-string-repro . >/dev/null
docker network inspect repro-net >/dev/null 2>&1 || docker network create repro-net >/dev/null
if ! docker ps -a --format '{{.Names}}' | grep -qx pg-lara-repro; then
  docker run -d --name pg-lara-repro --network repro-net -e POSTGRES_PASSWORD=pw -e POSTGRES_DB=lara_demo postgres:16 >/dev/null
fi
docker start pg-lara-repro >/dev/null
for i in $(seq 1 30); do docker exec pg-lara-repro pg_isready -U postgres -q 2>/dev/null && break; sleep 1; done
R="docker run --rm --user $(id -u):$(id -g) -e HOME=/tmp -v $PWD:/work -w /work --network repro-net laravel-empty-string-repro"
[ -d app ] || $R composer create-project --no-interaction --quiet laravel/laravel:^13.0 app
cp -r overlay/. app/
# テストを SQLite に向ける既定の上書きを外す（PostgreSQL で動かさないと 500 が出ない）
sed -i '/name="DB_CONNECTION"/d; /name="DB_DATABASE"/d' app/phpunit.xml
cat > app/.env <<'ENV'
APP_NAME=repro
APP_ENV=local
APP_KEY=
APP_DEBUG=true
LOG_CHANNEL=stderr
DB_CONNECTION=pgsql
DB_HOST=pg-lara-repro
DB_PORT=5432
DB_DATABASE=lara_demo
DB_USERNAME=postgres
DB_PASSWORD=pw
SESSION_DRIVER=array
CACHE_STORE=array
QUEUE_CONNECTION=sync
ENV
$R sh -c 'cd app && php artisan key:generate --force --quiet'
echo "setup done: $(grep -o '"version": "v13[^"]*"' app/composer.lock | head -1 | sed 's/"version": //') (laravel/framework)"
