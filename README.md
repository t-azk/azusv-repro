# azusv-repro

技術記事（[Zenn](https://zenn.dev/t_azk) / [azusv.com](https://azusv.com)）の再現コードと最小実装です。記事ごとにディレクトリを分け、ディレクトリ名は記事の slug と同じにしています。

コードはすべて自宅で書き直したもので、表名・列名・部品名・ロール名は架空です。業務のコードは含みません。

記事の読む順番（まず読む 3 本と目的別の一覧）は [azusv.com](https://azusv.com) に置いています。

## 仕組みの最小実装（記事が説明している仕組みを、動く最小の形にしたもの）

| ディレクトリ | 記事 | 中身 |
|---|---|---|
| [php-attributes-as-ai-guardrails](php-attributes-as-ai-guardrails/) | [「宣言しない」を違反にする ― PHP Attribute で AI 生成コードにガードレールを引く](https://zenn.dev/t_azk/articles/php-attributes-as-ai-guardrails) | 属性 2 つ、AST で宣言と実装を照合する検査、違反 3 件のサンプルと直した版、出力を固定するテスト |
| [ai-tests-passed-24-of-24](ai-tests-passed-24-of-24/) | [「テストが通る」と「守られている」は別 ― AI が書いたテストが、仕様を変えても 24/24 で通った](https://zenn.dev/t_azk/articles/ai-tests-passed-24-of-24) | 文字列一致の assert がコメントで通る再現と、Reflection で宣言を見る直し方。参考として正規表現の `/U` の最小再現 |
| [all-green-gates-pass-without-doing-task](all-green-gates-pass-without-doing-task/) | [AI エージェントの評価で、エージェントが 1 回も動かずに 6/6 合格した。CI の検査は「壊したら赤」であって「やったら緑」ではない](https://zenn.dev/t_azk/articles/all-green-gates-pass-without-doing-task)（[評価セットの全体](https://zenn.dev/t_azk/articles/judge-by-exit-code-not-by-llm)） | 評価セットの採点の骨組み。無関係なファイル 1 本で合格する当初の採点と、達成の条件を検査より先に見る直し方、模範解答による較正をテスト名で読める形に |
| [mutation-testing-false-red-same-exit-code](mutation-testing-false-red-same-exit-code/) | [変異検査で 11 件中 10 件の「検出」は、テストが起動できなかっただけだった ― 赤には 2 種類ある](https://zenn.dev/t_azk/articles/mutation-testing-false-red-same-exit-code) | 終了コード ≠ 0 を検出と数える採点 v1 と、先に無変異で基準を測る採点 v2。測定環境を壊すと v1 は 3/3「検出」のまま、v2 は ERROR で止まる |
| [guardrail-sensitivity-without-agent](guardrail-sensitivity-without-agent/) | [ガードレールが鈍いかを測る側に AI を置かない ― 「指示に乗らなかった」と「見逃した」を同じ緑にしない](https://zenn.dev/t_azk/articles/guardrail-sensitivity-without-agent)（[評価セットの全体](https://zenn.dev/t_azk/articles/judge-by-exit-code-not-by-llm)） | 評価セットの検出側の骨組み。負例（わざと違反する差分）を AI を通さず直接当て、感度あり／別の理由で赤／鈍い の 3 つに分ける判定。目印をクラス名にすると、生成器が落ちただけの赤が「感度あり」に化けるところまで |

## 不具合の再現（記事の症状・原因・直し方・確かめ方を、そのまま流せる形にしたもの）

| ディレクトリ | 記事 | 再現しているもの |
|---|---|---|
| [vite-plugin-vuetify-dynamic-component](vite-plugin-vuetify-dynamic-component/) | [vite-plugin-vuetify の自動 import は `<component :is>` の文字列を拾わない。警告はどこにも出ない](https://zenn.dev/t_azk/articles/vite-plugin-vuetify-dynamic-component) | 文字列で渡した部品が素の要素のまま描かれること、警告が出ないこと、確かめ方 |
| [vue-fallthrough-attrs-override-root-prop](vue-fallthrough-attrs-override-root-prop/) | [Vue 3 のフォールスルー属性は、ルートに置いた子コンポーネントの prop を後勝ちで上書きする。:type を書いても負ける](https://zenn.dev/t_azk/articles/vue-fallthrough-attrs-override-root-prop) | 子の prop が親の属性で上書きされること、`inheritAttrs: false` で直ること、テンプレートの順番との関係 |
| [laravel-validator-skips-rules-on-empty-string](laravel-validator-skips-rules-on-empty-string/) | [Laravel の integer ルールは空文字を素通しする ― 未入力の保存が、項目の型 8 つのうち 6 つで 500 になった話](https://zenn.dev/t_azk/articles/laravel-validator-skips-rules-on-empty-string) | 送った値 × ルール × ミドルウェアの有無の表を Laravel + PostgreSQL で流す。SQLite だと 500 が出ないことも |
| [postgres-privileges-count-not-configure](postgres-privileges-count-not-configure/) | [PostgreSQL の権限は「設定した」ではなく「数えた」にする](https://zenn.dev/t_azk/articles/postgres-privileges-count-not-configure) | 誰も GRANT していない関数が実行できること、既定権限の見え方、カタログから権限を数える SQL |
| [aclexplode-null-returns-no-rows](aclexplode-null-returns-no-rows/) | [aclexplode(NULL) は 0 行。PostgreSQL の権限一覧から、既定の PUBLIC EXECUTE が黙って消える](https://zenn.dev/t_azk/articles/aclexplode-null-returns-no-rows) | 症状・原因・直し方・確かめ方の SQL を 1 本にまとめたもの |
| [postgres-exclude-overlap-logical-delete-null](postgres-exclude-overlap-logical-delete-null/) | [PostgreSQL の EXCLUDE 制約に deleted_at WITH = を足すと、生きている行どうしの期間の重複が通ってしまう](https://zenn.dev/t_azk/articles/postgres-exclude-overlap-logical-delete-null) | 重複が通ってしまう状態の再現と、部分制約で直したあとの確かめ方 |
| [docker-build-no-cache-clears-cache-mounts](docker-build-no-cache-clears-cache-mounts/) | [docker build --no-cache はキャッシュマウントも捨てる。AI レビューの「消えない」を確かめずに手順に足していた](https://zenn.dev/t_azk/articles/docker-build-no-cache-clears-cache-mounts) | `--no-cache` 2 回で `RUN --mount=type=cache` が毎回空から始まること、通常ビルドでは残ること、BuildKit の古い版（docker-container ドライバ）での例外 |
| [npm-audit-omit-dev-zero-in-vite-project](npm-audit-omit-dev-zero-in-vite-project/) | [npm audit --omit=dev が 0 件でも本番に届く。全部 devDependencies の Vite 構成で成果物を数えた](https://zenn.dev/t_azk/articles/npm-audit-omit-dev-zero-in-vite-project) | 依存が全部 devDependencies の Vite 構成で `npm audit --omit=dev` が 0 件になること、ソースマップからバンドルに入ったパッケージを数えて検出と突き合わせる |
| [vuetify-4-utilities-lose-important](vuetify-4-utilities-lose-important/) | [Vuetify 4 で mb-4 が効かない箇所が出る。ユーティリティの !important が外れ、自分の CSS が勝つ](https://zenn.dev/t_azk/articles/vuetify-4-utilities-lose-important) | 同じ部品を Vuetify 3.13.8 と 4.4.0 で描き、`mb-4`・`pa-4`・`d-flex` の計算後の値が変わること、自分の規則をレイヤーに入れて直ることを、実際の Chromium のテストとビルドしたアプリで |

## 必要なもの

- PHP の 5 本: Docker（`composer:2` と `php:8.3-cli`）。ローカルに PHP は要りません。依存は `composer.lock` で固定しています
- Laravel の 1 本: Docker（`php:8.3-cli` を元にしたイメージと `postgres:16`）。`setup.sh` が Laravel を作ります
- Vue の 2 本: Node 22。各ディレクトリで `npm ci` → `npm test`。依存は `package-lock.json` で固定しています
- Vuetify の 1 本: Node 22 と Chromium（Playwright が入れます）。`v3/` と `v4/` のそれぞれで `npm ci` → `npm test`
- PostgreSQL の 3 本: Docker（`postgres:16` イメージ）。各ディレクトリの README にコマンドがあります
- Docker の 1 本: Docker（BuildKit）。古い版の BuildKit は docker-container ドライバで立てます
- npm の 1 本: Node 22。`npm ci --ignore-scripts` → `./run.sh`

## 方針

- 記事の本文と同じ出力が出ることを優先し、記事にない検証は「参考」と明記します
- 記事の slug を変えないのと同じで、ディレクトリ名も変えません

## License

MIT
