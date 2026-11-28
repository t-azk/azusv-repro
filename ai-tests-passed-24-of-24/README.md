# 「テストが通る」と「守られている」は別 ― AI が書いたテストが、仕様を変えても 24/24 で通った（最小再現）

記事: https://zenn.dev/t_azk/articles/ai-tests-passed-24-of-24

記事の §1「コメントの文字列で通っていた」と「どう直したか」を、動く形にしたものです。ファイルの中身を文字列にして `'#[AuditExempt('` を探す assert は、免除属性をコードから消した後も、docblock の案内文のせいで通ります。Reflection で宣言そのものを見れば見分けられます。§4 の正規表現の `/U` の話も参考として入れています。

## 環境

PHP 8.3 / PHPUnit 11.5（`composer.lock` で固定）。ローカルに PHP は要りません。Docker の `composer:2` と `php:8.3-cli` を使います。

## 使い方

```sh
./run.sh      # composer install → phpunit --testdox
```

7 件すべて緑です。「緑なのに壊れている」状態そのものをテスト名にしてあるので、`--testdox` の出力を読んでください。

```
Reflection (Tests\Reflection)
 ✔ 反転前 免除を宣言している
 ✔ 反転後 免除は無く記録必須の3つだけ コメントに惑わされない
Regex Ungreedy (Tests\RegexUngreedy)
 ✔ U無し recordだけ消えてsaveが残る
 ✔ U付き saveまで消えるのにcountは1のまま
 ✔ 量で測る歯止め 削れた行数が3行ちょうど
String Match (Tests\StringMatch)
 ✔ 反転前 免除属性が付いているので通る
 ✔ 反転後 免除属性は消えているのにコメントのせいで通る 偽の緑
```

話の順は String Match（壊れ方）→ Reflection（直し方）→ Regex Ungreedy（参考）です。出力はクラス名順に並びます。

## ファイル

| ファイル | 役割 |
|---|---|
| `samples/Before/StoreAction.php` | 反転前の生成物。`#[AuditExempt('…')]` を宣言している。docblock の `#[AuditExempt]` は括弧なしなので、引数つきの形を探す assert にはマッチしない |
| `samples/After/StoreAction.php` | 反転後の生成物。`#[MustAudit]` に変え、`record()` を呼ぶ。免除属性は消えているが、案内文に `#[AuditExempt('理由')]` と引数つきで書いてある |
| `tests/StringMatchTest.php` | 記事の `assertStringContainsString('#[AuditExempt(', $src)`。反転後にも通る（偽の緑） |
| `tests/ReflectionTest.php` | 記事の直し方。`ReflectionMethod::getAttributes()` の名前の配列を「含む」でなく「一致」で見る。反転後は Tx / 認可 / 記録必須の 3 つだけになり、免除は無い |
| `tests/RegexUngreedyTest.php` | 参考（記事 §4）。`/U` で `*?` が貪欲になり後ろの呼び出しまで消えるのに `count` は 1 のまま。歯止めは「有無」でなく「量」（削れた行数）で測る |
| `src/Attributes/*` / `src/AuditLog.php` | 属性 4 つと監査ログの代わり（中身は空） |

## 記事との違い

- 記事の「24/24」のスイートそのものは再現していません。壊れた assert 1 つと、その直し方だけです
- §4 は故障 1（`/U`）と故障 2（量で測る歯止め）だけです。故障 3（構文エラーで赤くなる変異）は含みません
- 記事 §2「対象が 0 件のまま通っていた」は、[php-attributes-as-ai-guardrails](../php-attributes-as-ai-guardrails/) の `samples/NoTarget.php` で動かしています。§3「CI で走っていなかった」は配線の話なので含みません
- 生成直後でまだ読み込めないファイルを見るなら、Reflection の代わりに `nikic/php-parser` でメソッドノードの `attrGroups` を見ます。その形は [php-attributes-as-ai-guardrails](../php-attributes-as-ai-guardrails/) の `check.php` にあります
