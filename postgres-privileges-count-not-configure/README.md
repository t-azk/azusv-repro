# PostgreSQL の権限は「設定した」ではなく「数えた」にする

記事: https://zenn.dev/t_azk/articles/postgres-privileges-count-not-configure

PostgreSQL 16（Docker の `postgres:16`）で確かめました。ロール名・スキーマ名・表名はすべて架空です。

## 使い方

```sh
docker run -d --name pg-repro -e POSTGRES_PASSWORD=pw postgres:16
./run.sh            # 6 本の SQL を、それぞれのロールで順に流す
docker rm -f pg-repro
```

`docker exec` でコンテナ内の `psql` を使うので、パスワードは要りません。ロール（`app_owner` / `app_rw` / `web_guest`）はクラスタ全体に作られるので、新しいコンテナで流してください。

## SQL と記事の対応

| ファイル | 実行ロール | 記事の話 |
|---|---|---|
| `01_setup.sql` | postgres | ロール 3 つと DB `demo` を作る |
| `02_schema.sql` | app_owner | スキーマ `app`、既定権限（`ALTER DEFAULT PRIVILEGES`）、列単位の GRANT、RLS を張った表と張り忘れた表、関数 2 つ |
| `03_guest.sql` | web_guest | A: 誰も GRANT していない関数をログイン前のロールが実行できる。C: 値は読めないが、表名・列名・コメントは読める |
| `04_rw.sql` | app_rw | B: GRANT を書いていないのに CRUD が付いている。RLS を張り忘れた表は全組織の行が見える |
| `05_snapshot.sql` | app_owner | D: `aclexplode(NULL)` は 0 行、`acldefault` で既定を実体にする、`pg_roles` と JOIN すると PUBLIC が消える、スキーマ非依存の既定権限は `pg_namespace` と INNER JOIN すると消える。E: 型の既定 ACL（参考） |
| `06_revoke.sql` | app_owner | F: `IN SCHEMA` 付きの既定権限 REVOKE は効かない。スキーマを指定しない REVOKE は効く。既存の関数は `REVOKE ... ON ALL FUNCTIONS` |

出力に出る ERROR のうち、次の 2 つはそこで止まるのが正しい動きです。

- `03_guest.sql` の `SELECT * FROM app.users`: `permission denied for table users`（値は読めない）
- `05_snapshot.sql` の E の `GRANT USAGE ON TYPE app._status`: `cannot set privileges of array types`（配列型には権限を付けられず、要素型の権限が使われる）
