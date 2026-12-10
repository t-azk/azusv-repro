# npm audit --omit=dev が 0 件でも本番に届く（再現）

記事: https://zenn.dev/t_azk/articles/npm-audit-omit-dev-zero-in-vite-project

依存を全部 `devDependencies` に置いた Vite の最小構成に、わざと古い `axios@0.21.1`・`vite@5.4.0`・`vitest@1.6.0` を入れてあります。`npm audit` は検出があるのに `npm audit --omit=dev` は 0 件になること、`vite build --sourcemap` の出力からバンドルに入ったパッケージを数えると `axios` だけが残り、`vite`・`vitest` の検出は利用者に届かないことを見ます。

## 環境

Node 22 / npm 11。`package-lock.json` で依存を固定しています。Node 以外は要りません。

## 使い方

```sh
npm ci --ignore-scripts   # 古い版をわざと入れるので、スクリプトは走らせない
./run.sh                  # npm audit → npm audit --omit=dev → vite build --sourcemap → count-bundled.mjs
```

`count-bundled.mjs` は `dist/assets/*.js.map` の `sources` から `node_modules/<パッケージ名>` を集計し、`npm audit --json` の検出と名前で突き合わせます。検出ごとに、そのパッケージ自身に勧告があるか（勧告あり）、脆弱なパッケージに依存しているだけか（依存経由）も出します。

## 期待する出力（`results/2026-12-10.md` に全文）

```
== npm audit
5 vulnerabilities (1 moderate, 2 high, 2 critical)
== npm audit --omit=dev
found 0 vulnerabilities
== count-bundled.mjs
バンドルに入ったパッケージ: 1
  axios
npm audit の検出: 5 パッケージ
  axios      high      勧告あり  → バンドルに入る（利用者に届く）
  esbuild    moderate  勧告あり  → 入らない（ビルド時・テスト時だけ）
  tinypool   critical  勧告あり  → 入らない（ビルド時・テスト時だけ）
  vite       high      勧告あり  → 入らない（ビルド時・テスト時だけ）
  vitest     critical  勧告あり  → 入らない（ビルド時・テスト時だけ）
```

## 注意

- 検出の件数と severity は npm の勧告データベースの更新で変わります。「`--omit=dev` が 0 件」と「バンドルに残るのは axios だけ」は変わりません
- ソースマップに出るのはバンドルに残ったものだけです。tree shaking で消えたものは数えません。ビルド時のツール（vite、esbuild）の勧告が無害だという意味ではありません
- SSR や Node を実行時に動かす構成では、`--omit=dev` の分類がそのまま意味を持ちます。この再現はビルドだけの構成の話です
