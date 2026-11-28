# azusv-repro

技術記事（[Zenn](https://zenn.dev/t_azk) / [azusv.com](https://azusv.com)）の再現コードです。記事ごとにディレクトリを分け、ディレクトリ名は記事の slug と同じにしています。

コードはすべて自宅で書き直した最小再現で、表名・列名・部品名・ロール名は架空です。業務のコードは含みません。

| ディレクトリ | 記事 | 再現しているもの |
|---|---|---|
| [vite-plugin-vuetify-dynamic-component](vite-plugin-vuetify-dynamic-component/) | [vite-plugin-vuetify の自動 import は `<component :is>` の文字列を拾わない。警告はどこにも出ない](https://zenn.dev/t_azk/articles/vite-plugin-vuetify-dynamic-component) | 文字列で渡した部品が素の要素のまま描かれること、警告が出ないこと、確かめ方 |
| [vue-fallthrough-attrs-override-root-prop](vue-fallthrough-attrs-override-root-prop/) | [Vue 3 のフォールスルー属性は、ルートに置いた子コンポーネントの prop を後勝ちで上書きする。:type を書いても負ける](https://zenn.dev/t_azk/articles/vue-fallthrough-attrs-override-root-prop) | 子の prop が親の属性で上書きされること、`inheritAttrs: false` で直ること、テンプレートの順番との関係 |
| [postgres-privileges-count-not-configure](postgres-privileges-count-not-configure/) | [PostgreSQL の権限は「設定した」ではなく「数えた」にする](https://zenn.dev/t_azk/articles/postgres-privileges-count-not-configure) | 誰も GRANT していない関数が実行できること、既定権限の見え方、カタログから権限を数える SQL |
| [aclexplode-null-returns-no-rows](aclexplode-null-returns-no-rows/) | [aclexplode(NULL) は 0 行。PostgreSQL の権限一覧から、既定の PUBLIC EXECUTE が黙って消える](https://zenn.dev/t_azk/articles/aclexplode-null-returns-no-rows) | 症状・原因・直し方・確かめ方の SQL を 1 本にまとめたもの |
| [postgres-exclude-overlap-logical-delete-null](postgres-exclude-overlap-logical-delete-null/) | [PostgreSQL の EXCLUDE 制約に deleted_at WITH = を足すと、生きている行どうしの期間の重複が通ってしまう](https://zenn.dev/t_azk/articles/postgres-exclude-overlap-logical-delete-null) | 重複が通ってしまう状態の再現と、部分制約で直したあとの確かめ方 |

## 必要なもの

- Vue の 2 本: Node 22。各ディレクトリで `npm ci` → `npm test`。依存は `package-lock.json` で固定しています
- PostgreSQL の 3 本: Docker（`postgres:16` イメージ）。各ディレクトリの README にコマンドがあります

## 方針

- 記事の本文と同じ出力が出ることを優先し、記事にない検証は「参考」と明記します
- 記事の slug を変えないのと同じで、ディレクトリ名も変えません

## License

MIT
