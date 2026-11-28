# aclexplode(NULL) は 0 行。PostgreSQL の権限一覧から、既定の PUBLIC EXECUTE が黙って消える

記事: https://zenn.dev/t_azk/articles/aclexplode-null-returns-no-rows

PostgreSQL 16（Docker の `postgres:16`）で確かめました。ロール名・スキーマ名・関数名は架空です。

## 使い方

```sh
docker run -d --name pg-repro -e POSTGRES_PASSWORD=pw postgres:16
docker exec -i pg-repro psql -X -U postgres -d postgres -c "CREATE DATABASE acl_demo;"
docker exec -i pg-repro psql -X -U postgres -d acl_demo -f - < repro.sql
docker rm -f pg-repro
```

`repro.sql` は記事の順（準備 → 症状 → 原因 → 直し方 → 確かめ方）に `\echo` で区切ってあります。ロール（`app_owner` / `reader`）はクラスタ全体に作られるので、同じコンテナで流し直すときは `CREATE ROLE` が「already exists」で失敗しますが、そのまま続きます。
