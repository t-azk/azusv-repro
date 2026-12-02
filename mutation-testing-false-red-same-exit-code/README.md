# 変異検査で 11 件中 10 件の「検出」は、テストが起動できなかっただけだった ― 赤には 2 種類ある（再現）

記事: https://zenn.dev/t_azk/articles/mutation-testing-false-red-same-exit-code

記事の主張「終了コードが 0 以外なら検出、という採点は『測れていない』を『検出』に数える」を、PHPUnit だけの最小構成で動かしたものです。Laravel も DB も使いません。

## 環境

PHP 8.3（Docker の `php:8.3-cli`）/ PHPUnit 11.5。ローカルに PHP も composer も要りません。

## 使い方

```sh
./setup.sh    # イメージを作り、PHPUnit を入れる（1 回だけ）
./run.sh      # 4 通り流す
./clean.sh    # イメージと vendor を消す
```

## 何を動かすか

- `app/src/Guard.php`: 添付ファイルの数と拡張子を見る小さなクラス。`app/tests/GuardTest.php` にテスト 3 本
- `mutations/list.txt`: 変異 3 つ（ファイル | 置換前 | 置換後）。`<=` を `<` に、`strtolower` を外す、フィルタの否定を外す
- `judge-v1.sh`: 当初の採点。変異を当てて `phpunit` を回し、終了コードが 0 以外なら DETECTED、0 なら MISSED
- `judge-v2.sh`: 直した採点。先に無変異で基準を測り、緑でなければ ERROR で中止。変異の置換が 1 か所当たったことを確かめ、まとめ行（`Tests: 3, Failures: 1`）を正規表現で読み、実行数を基準と突き合わせる。結果は DETECTED / MISSED / ERROR の 3 値で、終了後にもう一度基準を測る。テストが例外で落ちた変異（`Errors: n`）は、ものさしの故障と見分けられないので DETECTED でなく ERROR に寄せる。ERROR が 1 つでもあれば終了コードを 0 以外にする
- `app/tests/TestCase.php`: 測定環境の故障を作る場所。`DB_HOST` が空なら `setUp()` で例外を投げる（実際の環境では DB 接続の失敗だったものを、環境変数 1 つで真似ている）

## 期待する出力

| # | 環境 | 採点 | 結果 |
|---|---|---|---|
| 1 | 正常（`DB_HOST=db`） | v1 | `DETECTED 3/3`（exit 1 が 3 回） |
| 2 | 正常 | v2 | `baseline: GREEN (3 tests, exit 0)` → `DETECTED 3/3, ERROR 0` |
| 3 | 故障（`DB_HOST` が空） | v1 | **`DETECTED 3/3`**（exit 2 が 3 回。壊す前から赤なのに「検出」） |
| 4 | 故障 | v2 | `baseline: ERROR (exit 2, tests=3, failures=?, errors=3) -> ものさしの故障。中止`。`DETECTED 0/0, ERROR 1` |

3 が記事の「偽の赤」です。終了コードは 1 から 2 に変わっているのに、v1 は 0 以外しか見ていないので同じ結果になります。

## 記事との違い

- 記事の環境は Laravel の `php artisan test --parallel` で、並列実行の子プロセスに環境変数が渡らず DB 接続で落ちました。ここでは `setUp()` の例外で代えています。PHPUnit はテスト中のエラーを exit 2 で返すので、記事の「当時は 1」とは値が違います。値が違っても v1 の結果が変わらないことが、記事の主張です
- 記事の「逆向き」（判定式が vitest の区切り行を掴んで見逃しと誤報）は、vitest の出力形式に依存するので入れていません
- 変異の置換は `sed` です。置換が 1 か所に当たることを v2 が確かめます（当たらなければ ERROR）。途中で止めても `trap` が元に戻しますが、戻っていなければ `app/src/Guard.php.orig` を `Guard.php` に戻してください
