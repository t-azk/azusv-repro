# vite-plugin-vuetify の自動 import は `<component :is>` の文字列を拾わない

記事: https://zenn.dev/t_azk/articles/vite-plugin-vuetify-dynamic-component

## 環境

vite 8.3.8 / vue 3.5.46 / vuetify 4.3.4 / vite-plugin-vuetify 2.1.3 / @vitejs/plugin-vue 6.0.11 / vitest 5.1.1 / @vue/test-utils 2.6.0 / happy-dom 21.0.4（`package-lock.json` で固定）。Node 22。

## 使い方

```sh
npm ci
npm test                  # 症状と確かめ方
npm run test:detect       # console.warn を捕まえる方式では検知できないことの実証
npm run dev               # ブラウザで見る（http://localhost:5173）
```

## 何が見られるか

- `src/App.vue`: 静的な `<v-card>`、文字列の `<component :is="'v-btn'">`、import した部品の `<component :is="VChip">` を並べたもの
- `test/app.test.js`（`npm test`）: 静的タグは本物の `div.v-card`、import した部品は `span.v-chip`、文字列の `:is` だけが素の `<v-btn>` 要素のまま残ることを確かめます。出力の HTML と `console.warn` の中身をログに出します（警告は 0 件です）。記事の「直ったことの確かめ方」のガード（`expect(w.html()).not.toMatch(/<v-[a-z]/)`）も同じファイルにあり、この App では赤になるので `it.fails` で「赤になること」を確かめています
- `test/detect.test.js` + `test/setup.js`（`npm run test:detect`）: 「Failed to resolve component」の警告を捕まえてテストを赤くする仕掛けです。Vue は `<component :is>` の文字列が解決できなくても警告を出さないので、この方式では検知できず、緑のまま通ります
- `test/probe.test.js`: `:not(:defined)` と `customElements` での探し方の比較。happy-dom は `:defined` を実装していないので全要素が返ります（ブラウザでは未定義の要素だけが返ります）。`createVuetify({ components: { VBtn } })` と登録すれば文字列でも `BUTTON` になることも出します

ブラウザでの確かめ方は、`npm run dev` で開いて DevTools のコンソールで `document.querySelectorAll(':not(:defined)')` を打ちます。`<v-btn>` が返れば、それが拾われなかった部品です。
