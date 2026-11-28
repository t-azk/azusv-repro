# PostgreSQL の EXCLUDE 制約に deleted_at WITH = を足すと、生きている行どうしの期間の重複が通ってしまう

記事: https://zenn.dev/t_azk/articles/postgres-exclude-overlap-logical-delete-null

PostgreSQL 16（Docker の `postgres:16`）で確かめました。表名・列名は架空です。

## 使い方

```sh
docker run -d --name pg-repro -e POSTGRES_PASSWORD=pw postgres:16
docker exec -i pg-repro psql -X -U postgres -d postgres -c "CREATE DATABASE org_demo;"
docker exec -i pg-repro psql -X -U postgres -d org_demo -f - < repro.sql
docker rm -f pg-repro
```

`repro.sql` は 1〜8 の段に `\echo` で区切ってあります。1〜3 と 5 で出る ERROR は、そこで止まるのが正しい動きです（`ON_ERROR_STOP off` で続きます）。4 が症状、6 が直し方、7 が確かめ方、8 は記事に無い別案です。4 の SELECT の `id` は記事の表（4 と 8）と違う値になります（流した INSERT の回数が違うため）。
