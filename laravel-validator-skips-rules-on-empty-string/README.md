# Laravel の integer ルールは空文字を素通しする ― 未入力の保存が、項目の型 8 つのうち 6 つで 500 になった話（再現）

記事: https://zenn.dev/t_azk/articles/laravel-validator-skips-rules-on-empty-string

記事の「一般化するとこうなる」の表（送った値 × ルール × ミドルウェアの有無）を、そのまま流せる形にしたものです。Laravel 本体はリポジトリに入れず、`setup.sh` が `composer create-project` で作ってから `overlay/` の 5 ファイルを上書きします。

## 環境

PHP 8.3（Docker の `php:8.3-cli` に pdo_pgsql を足したもの）/ laravel/framework v13.44.1（`laravel/laravel:^13.0` から作成。新しい 13.x でも同じはずです）/ PostgreSQL 16（Docker の `postgres:16`）。ローカルに PHP も composer も要りません。

**PostgreSQL で流す必要があります。** 2（ミドルウェアを外した場合）を SQLite で流すと 500 が 1 つも出ません（`run.sh` の 3 で見られます）。1 の `nullable` の行（NOT NULL 違反）は SQLite でも 500 です。

## 使い方

```sh
./setup.sh    # イメージを作る → postgres:16（コンテナ名 pg-lara-repro）を起動 → Laravel を作る → overlay/ を上書き（1 回だけ。1〜2 分）
./run.sh      # 表の 3 通りを流す
./clean.sh    # コンテナ・ネットワーク・イメージ・作った Laravel を消す
```

## 期待する出力

`run.sh` の 1 と 2 が記事の表です。各行は「ルール / 既存の値 / 送った値 => HTTP ステータス」です。

| 送った値 | ルール | 1. ミドルウェア既定 | 2. ミドルウェアを外した場合 |
|---|---|---|---|
| `quantity=''` | `integer` | 422（must be an integer） | **500**（`22P02`） |
| `quantity=''` | `nullable, integer` | **500**（`23502` NOT NULL 違反） | **500**（`22P02`） |
| `quantity=''` | `required, integer` | 422 | 422 |
| `start_date=''` | `date` | 422 | **500**（`22007`） |
| `memo=''` | `string` | 422 | 200（`''` が保存される） |

最後の行（既存の値が 0 の行に `quantity=''`）は、1 では他の `integer` の行と同じ 422、2 では 200 になります。integer キャストが `''` を 0 にし、既存の 0 と同じなので Eloquent が UPDATE を発行しないためです。記事の「元の値が 0 の行は通ります」はこれで、キャストを外すと同じ行が 500（`22P02`）になります。

## ファイル

| ファイル | 役割 |
|---|---|
| `overlay/database/migrations/…create_items_table.php` | `items` 表。`quantity` は integer NOT NULL、`start_date` は nullable、`memo` は text NOT NULL |
| `overlay/app/Models/Item.php` | `quantity` を integer キャスト |
| `overlay/routes/web.php` | 更新のルート。ルールを URL の `plain` / `nullable` / `required` で切り替える（再現用） |
| `overlay/tests/Feature/EmptyStringTest.php` | 表の行を 1 件ずつ送って、ステータスと中身を STDERR に出す。assert はしない（結果を見るためのテスト） |
| `overlay/bootstrap/app.php` | Laravel 13 の既定に、環境変数 `REPRO_REMOVE=1` で `ConvertEmptyStringsToNull` を外す 3 行を足したもの |
| `Dockerfile` | `php:8.3-cli` + pdo_pgsql + composer |
| `setup.sh` / `run.sh` / `clean.sh` | 上の「使い方」 |

## 記事との違い

- ルールを URL で切り替えるルートと、結果を表に出すだけのテストは再現用です。記事の環境は FormRequest でした
- `setup.sh` は Laravel の `phpunit.xml` から `DB_CONNECTION` / `DB_DATABASE` の上書き（既定で SQLite の in-memory を向く）を消します。消さないと 500 が出ません
- 記事の表に無い 3（SQLite）は参考です
