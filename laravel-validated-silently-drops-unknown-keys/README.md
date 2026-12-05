# Laravel の validated() はルールに無いキーを黙って落とす。FailOnUnknownFields もクエリ文字列は見ない（再現）

記事: https://zenn.dev/t_azk/articles/laravel-validated-silently-drops-unknown-keys

記事の「症状」「直し方」「直ったことの確かめ方」を、そのまま流せる形にしたものです。Laravel 本体はリポジトリに入れず、`setup.sh` が `composer create-project` で作ってから `overlay/` の 5 ファイルを上書きします。DB は使いません。

## 環境

PHP 8.3（Docker の `php:8.3-cli`）/ laravel/framework v13.45.0（`laravel/laravel:^13.0` から作成。`FailOnUnknownFields` がある 13.x なら同じはずです）。ローカルに PHP も composer も要りません。

## 使い方

```sh
./setup.sh    # イメージを作る → Laravel を作る → overlay/ を上書き（1 回だけ。1〜2 分）
./run.sh      # 記事の表を流す
./clean.sh    # イメージと作った Laravel を消す
```

## 期待する出力

各行は「メソッド URL [送った本文] => HTTP ステータス 応答」です。

| リクエスト | FormRequest | 結果 |
|---|---|---|
| `GET /items?status=active&tel=090` | ルールだけ | 200、`validated` は `{"status":"active"}`（`tel` が消える） |
| `GET /items?tel=090` | ルールだけ | 200、`validated` は `[]` |
| `POST /items` `{"status":"active","tel":"090"}` | ルールだけ | 200、同上 |
| `GET /items-attribute-only?status=active&tel=090` | `#[FailOnUnknownFields]` だけ | **200**（クエリ文字列は見ない） |
| `POST /items-attribute-only` `{"status":"active","tel":"090"}` | `#[FailOnUnknownFields]` だけ | 422 `The tel field is prohibited.` |
| `GET /items-strict?status=active&tel=090` | 属性 + `after()` | 422 `The tel field is not a search condition.` |
| `GET /items-strict?status=active&page=2` | 属性 + `after()` | 200（`page` は許可） |
| `GET /items-strict?filter[status]=active` | 属性 + `after()` | 200（入れ子のルール `filter.status` に一致） |
| `GET /items-strict?filter[tel]=090` | 属性 + `after()` | 422 `The filter.tel field is not a search condition.` |
| `POST /items-strict` `{"status":"active","tel":"090"}` | 属性 + `after()` | 422 `The tel field is prohibited.` |

2 つ目のテスト `test_unknown_search_key_is_rejected` が記事の「直ったことの確かめ方」です。`StrictSearchRequest` の `after()` を消すと GET の行で赤くなります。

## ファイル

| ファイル | 役割 |
|---|---|
| `overlay/app/Http/Requests/SearchRequest.php` | ルールだけの FormRequest（症状） |
| `overlay/app/Http/Requests/AttributeOnlySearchRequest.php` | `#[FailOnUnknownFields]` だけ付けたもの（クエリ文字列が素通りする確認用） |
| `overlay/app/Http/Requests/StrictSearchRequest.php` | 属性 + `after()` でクエリ文字列のキーも突き合わせる（直し方） |
| `overlay/routes/web.php` | 3 つの FormRequest を受け、`validated()` の中身を返すだけのルート |
| `overlay/tests/Feature/UnknownKeysTest.php` | 表を STDERR に出すテストと、422 を固定するテスト |
| `Dockerfile` | `php:8.3-cli` + composer |
| `setup.sh` / `run.sh` / `clean.sh` | 上の「使い方」 |

## 記事との違い

- ルートは検索せず `validated()` の中身を返すだけです。記事の環境では検索条件として使っていました
- `after()` はクエリを `.` 区切りに平らにしてから（`Arr::dot`）、ルールのキーをパターンとして突き合わせます（`Str::is`）。当初の版はルールのキーをそのまま比べていて、`filter.status` のような入れ子のルールがあると正しい条件まで 422 にしていました（2026-12-06 修正）
- `after()` の許可リストに `page` を入れています。ページ番号など条件以外のキーは、ルールに足すか許可リストに入れる必要があります
- `AttributeOnlySearchRequest` は記事の注意書き（クエリ文字列は見ない）を確かめるためのもので、記事のコードにはありません
