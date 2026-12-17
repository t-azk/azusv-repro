# Vuetify 4 で、自分の CSS と重なるユーティリティ（mb-4・d-flex など）が効かなくなる

記事: [Vuetify 4 で mb-4 が効かない箇所が出る。ユーティリティの !important が外れ、自分の CSS が勝つ](https://zenn.dev/t_azk/articles/vuetify-4-utilities-lose-important)

Vuetify 3 のユーティリティは `!important` 付きでした。Vuetify 4 は `!important` を外してカスケードレイヤー（`@layer`）に入れたので、レイヤーに入っていない自分の CSS が勝つ側に変わります。同じ部品を 3 系と 4 系で描いて、計算後のスタイルを比べます。

## 環境

`v3/` は vuetify 3.13.8、`v4/` は vuetify 4.4.0。違いは `package.json` のこの 1 行だけで、ほかのファイルは同じです（vue 3.5.47 / vite 8.4.2 / vite-plugin-vuetify 2.1.3 / vitest 5.1.2。`package-lock.json` で固定）。

Node 22 が必要です（Node 20 では、テストが失敗したときに Vitest の表示が落ちます）。テストは Vitest の browser mode で実際の Chromium を使います。

## 使い方

```sh
(cd v3 && npm ci) && (cd v4 && npm ci)
npx --prefix v4 playwright install chromium   # Chromium が無ければ
(cd v3 && npm test)                           # 14 件とも緑
(cd v4 && npm test)                           # 14 件とも緑。期待値は版ごとに書き分けてあります
(cd v4 && npm run build && node ../scripts/measure-built.mjs)   # ビルドしたアプリを Chromium で開いて測る（4179 番のポートを使います）
bash scripts/count-important.sh               # ビルドした CSS の !important の数と .d-flex / .mb-4 の規則
bash run.sh                                   # 上を全部流して results/<日付>.md に書く（落ちたテストが無いかは、書かれたファイルで確かめます）
```

## 結果（2026-12-15。`results/2026-12-15.md`）

広い規則やリセットに、ユーティリティで例外を付けている形（`BroadRule.vue`）と、その直し方（`BroadRuleLayered.vue`）です。テストでも、ビルドしたアプリを開いた測定でも同じ値でした。

| 形 | 3.13.8 | 4.4.0 |
|---|---|---|
| `.detail p { margin: 0 }` の中の `<p class="mb-4">` の margin-bottom | `16px` | `0px` |
| `ul { padding: 0 }` と `<ul class="pa-4">` の padding-left | `16px` | `0px` |
| 上の 2 つの規則を自分のレイヤーに入れ、順番をユーティリティより前にした版の margin-bottom | `16px` | `16px` |
| 同じ版の padding-left | `16px` | `16px` |
| 直した後の部品で、`layers.css` の中身を Vuetify の CSS より後に置いた場合の margin-bottom | `16px` | `0px` |
| `@layer my-app-base { .note.strong-note { margin-top: 3px } }` と、レイヤーに入れていない `p { margin-top: 7px }` | `7px` | `7px` |

期待値は版ごとに書き分けてあるので、4.4.0 でもテストは緑です（落ちる様子は見られません。値は `npm test` の出力に出ます）。3.13.8 はユーティリティが `!important` 付きなので、レイヤーの有無や順番に関係なく `16px` です。

同じ要素に、自分の CSS とユーティリティで矛盾する指定を書いている形です。

| 形 | 3.13.8 | 4.4.0 |
|---|---|---|
| `<style scoped>` の `.box { display: block }` と `class="box d-flex"` | `flex` | `block` |
| 自分の宣言を消した版 | `flex` | `flex` |
| scoped でない `.plain { display: block }` と `d-flex` | `flex` | `block` |
| Vuetify より前に読み込んだ `.early { display: block }` と `d-flex` | `flex` | `block` |

変わらなかったものと、`!important` が残っているユーティリティです。

| 形 | 3.13.8 | 4.4.0 |
|---|---|---|
| `<v-btn class="px-8">` の padding-left | `32px` | `32px` |
| `<v-card-text class="pa-0">` の padding-top | `0px` | `0px` |
| `.mine { pointer-events: auto }` と `pointer-events-none` | `none` | `none` |
| `.mine-important { pointer-events: auto !important }` と `pointer-events-none` | `auto` | `none` |

最後の行の 3.13.8 は、どちらも `!important` でレイヤーが無く詳細度も同じなので、後に読み込んだ方が勝ちます。Vuetify の CSS を先に読み込んだ場合の値です（順番を逆にすると `none` でした。こちらはテストに入れていません）。4.4.0 は順番に関係なく `none` です。

ビルドした CSS の `!important` は、3.13.8 が 5,878 個、4.4.0 が 37 個です。どちらも `OtherCases.vue` に書いた自分の 1 個を含むので、Vuetify の分は 5,877 個と 36 個です。4.4.0 でユーティリティのレイヤーに残っているのは `.hidden-*`、`.pointer-events-none`、`.pointer-events-auto`、`.pointer-pass-through`、`.d-sr-only` です。

## ファイル

| ファイル | 役割 |
|---|---|
| `src/components/BroadRule.vue` | 直す前。`.detail p { margin: 0 }` と `ul { padding: 0 }` に、`mb-4`・`pa-4` で例外を付けている |
| `src/components/BroadRuleLayered.vue` と `public/layers.css` | 直した後。自分の規則をレイヤーに入れ、レイヤーの順番をユーティリティより前にした |
| `src/components/ScopedBox.vue` と `ScopedBoxFixed.vue` | 同じ要素に `.box { display: block }` と `d-flex` を付けている形と、自分の宣言を消した版 |
| `src/components/LayeredVsUnlayered.vue` | レイヤーに入れた自分の規則が、入れていない自分の規則に負ける形 |
| `src/components/OtherCases.vue` | scoped でない CSS、Vuetify の部品をユーティリティで上書きする形、`!important` が残っているユーティリティ |
| `src/App.vue` | ビルドして開く用。直す前と直した後は同じセレクタを使うので同じページには出さず、URL に `?fixed` を付けると直した後を出す |
| `tests/broad-rule.spec.js`・`broad-rule-layered.spec.js`・`layers-order.spec.js`・`other-cases.spec.js` | 上の表の値を `getComputedStyle` で見るテスト。`ScopedBox` のテストは `other-cases.spec.js` にあります。`layers.css` と「Vuetify より前の CSS」は、テストが `<head>` の先頭に入れる |
| `scripts/measure-built.mjs` | ビルドしたアプリを Chromium で開いて、直す前と直した後の値を取る |
| `scripts/count-important.sh` | ビルドした CSS の集計 |
