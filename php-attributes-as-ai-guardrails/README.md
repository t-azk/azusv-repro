# 「宣言しない」を違反にする ― PHP Attribute で AI 生成コードにガードレールを引く（最小実装）

記事: https://zenn.dev/t_azk/articles/php-attributes-as-ai-guardrails

記事の「最小再現」の節を、そのまま動く形にしたものです。書込メソッドに `#[MustAudit]`（監査ログを記録する）か `#[AuditExempt('理由')]`（記録しない。理由つき）を必ず宣言してもらい、宣言と実装が合っているかを AST（nikic/php-parser）で照合します。宣言が無ければ違反です。

## 環境

PHP 8.3 / nikic/php-parser 5.10 / PHPUnit 11.5（`composer.lock` で固定。記事の実行時は php-parser 5.9 で、出力は同じです）。ローカルに PHP は要りません。Docker の `composer:2` と `php:8.3-cli` を使います。

## 使い方

```sh
./run.sh      # composer install → 違反サンプルの検査（exit 1）→ 直した版（exit 0）→ テスト
```

個別に流すなら:

```sh
U="--rm --user $(id -u):$(id -g) -e HOME=/tmp -v $PWD:/app -w /app"
docker run $U composer:2 install
docker run $U php:8.3-cli php check.php samples/ItemAction.php
docker run $U php:8.3-cli vendor/bin/phpunit
```

## 期待する出力

`samples/ItemAction.php`（5 メソッドのうち OK は 2 つ）に検査を当てると、記事と同じ 3 件が出て exit 1 になります。

```
FAIL AUDIT_DECLARED_BUT_NOT_CALLED  update()    fix: record() を呼ぶか、免除を宣言する
FAIL UNDECLARED_AUDIT_INTENT        delete()    fix: #[MustAudit] か #[AuditExempt(理由)] を宣言する
FAIL EXEMPT_REASON_INSUFFICIENT     restore()   fix: 免除理由を 15 字以上で、何が業務操作でないのかが分かるように書く
3 violation(s)
```

`update()` はコメントアウトした `record()` が AST に載らないので違反になります。文字列検索ならコメントでも通ります（その話は [テストが 24/24 で通ったまま防御が消えていた話](https://zenn.dev/t_azk/articles/ai-tests-passed-24-of-24)）。

## ファイル

| ファイル | 役割 |
|---|---|
| `src/Attributes/MustAudit.php` / `AuditExempt.php` | 宣言用の属性 2 つ |
| `src/AuditLog.php` / `src/Item.php` | サンプルが触る監査ログとモデルの代わり（中身は空） |
| `samples/ItemAction.php` | 検査対象。記事のサンプルそのもの（違反 3 件） |
| `samples/ItemActionFixed.php` | 3 件を直した版（0 件） |
| `samples/NoTarget.php` | 検査対象のメソッドが無いファイル。0 件で緑になるが、何も検査していない（記事「対象 0 件の緑について」） |
| `check.php` | 検査の本体。宣言の有無 → `record()` の呼び出しの有無 → 免除理由の質、の順に見て、違反コードと直し方を返す |
| `tests/CheckTest.php` | `check.php` を実行して、出力と終了コードを固定するテスト |

## 記事との違い

- 書込メソッドの判定（`isWriteMethod`）は、このサンプルでは「コンストラクタとマジックメソッド以外の public メソッド」を全部書込として扱います。記事の注記にあるとおり、本稼働版は本文の AST（モデルの保存呼び出しの有無）で判定し、監査ログクラスがそのクラスで DI されているかまで見ます
- 持ち込むときに置き換えるのはこの 2 か所です。`isWriteMethod()` を本文の保存呼び出しの有無に、`record()` の検出を監査ログクラスのプロパティ経由の呼び出しに限定します（今は `$anything->record()` で通ります）
- 直した版（`ItemActionFixed.php`）、対象 0 件のサンプル（`NoTarget.php`）、テスト、`run.sh` は記事にありません。記事の「対象 0 件の緑について」と「わざと違反したサンプルを置いて赤くなることを確かめる」を動かす形にしたものです。検査に無いファイルを渡したときは、0 件の緑にせず exit 2 で止めます
- CI への配線（記事の 3 層目）は含みません。`check.php` の exit 1 を CI で止めるだけです
