# Vue 3 のフォールスルー属性は、ルートに置いた子コンポーネントの prop を後勝ちで上書きする

記事: https://zenn.dev/t_azk/articles/vue-fallthrough-attrs-override-root-prop

## 環境

vue 3.5.46 / vitest 5.1.2 / @vue/test-utils 2.6.0 / happy-dom 21（`package-lock.json` で固定）。Node 22。

## 使い方

```sh
npm ci
npm test                                             # 全部緑。各ケースの結果はログに出ます
npx vitest run --reporter=verbose --silent=false     # ログを見る
```

## ファイル

| ファイル | 役割 |
|---|---|
| `src/DisplayValue.vue` | 表示用の子。`type` prop（`text` / `date` / `datetime`）で整形する |
| `src/TextField.vue` | 壊れた版。`readonly` のとき `DisplayValue` をルートに描く。`type` を prop として宣言していないので、親の `type="datetime-local"` がフォールスルーで子に届き、`:type="displayType"` を上書きする |
| `src/TextFieldFixed.vue` | 直した版。`defineOptions({ inheritAttrs: false })` と、自動では届かなくなる `class` / `style` の明示渡し（`:class="$attrs.class" :style="$attrs.style"`） |
| `src/TextFieldDeclared.vue` | 別案。包む側で `type` を prop として宣言する（宣言した prop は転送されない）。入力欄には `:type` を自分で渡す |
| `src/OrderA.vue` | 順番の検証 A: `inheritAttrs` 既定のまま、`v-bind="$attrs"` の後に `:type` → 負ける |
| `src/OrderB.vue` | 順番の検証 B: `inheritAttrs: false` + `v-bind="$attrs"` の後に `:type` → 直る |
| `src/OrderC.vue` | 順番の検証 C: `inheritAttrs: false` + `:type` の後に `v-bind="$attrs"` → 負ける |

## テスト

- `test/text-field.test.js`: 記事の「直ったことの確かめ方」。直す前は子の `props('type')` が `'datetime-local'`、直した後は `'datetime'`
- `test/fallthrough.test.js`: 壊れた版・直した版・別案を `datetime-local` と `date` で比べ、HTML と子が受け取った `type`、`console.warn` の回数（0）をログに出す。`date` は読み替え前後が同じ値なので壊れたままでも正常に見える
- `test/order.test.js`: 順番の検証 A / B / C
