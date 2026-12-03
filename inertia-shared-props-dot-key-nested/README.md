# Inertia の共有 props はドット付きキーを入れ子に展開する。props['i18n.labelOverrides'] は引けない（再現）

記事: https://zenn.dev/t_azk/articles/inertia-shared-props-dot-key-nested

Inertia のリクエストとして `/items` を取り、サーバー（inertia-laravel）が返す page オブジェクトの props を印字します。最上位のドット付きキー `'i18n.labelOverrides'` が `i18n → labelOverrides` の入れ子になり、フラットなキーでは引けないことを見ます。Laravel 本体はリポジトリに入れず、`setup.sh` が `composer create-project` で作ってから `overlay/` の 2 ファイルを上書きします。DB も Node も使いません。

## 環境

PHP 8.3（Docker の `php:8.3-cli`）/ laravel/framework v13.45 / inertiajs/inertia-laravel v2.0.28（`^2.0` から作成。展開するコードは 0.6.11 にもあるので、古い版でも同じはずです）。ローカルに PHP も composer も要りません。

## 使い方

```sh
./setup.sh    # イメージを作る → Laravel と inertia-laravel を入れる → overlay/ を上書き（1 回だけ。1〜2 分）
./run.sh      # props を印字する
./clean.sh    # イメージと作った Laravel を消す
```

`setup.sh` が途中で止まったら、`./clean.sh` を流してからやり直してください（中途半端な `app/` が残ると 2 回目は作り直しを飛ばします）。

## 期待する出力

```
--- props = {
    "i18n": {
        "labelOverrides": {
            "item.title": "件名（上書き）"
        }
    },
    "i18n_locale": "ja",
    "items": []
}
--- props['i18n.labelOverrides'] = NULL
--- props['i18n']['labelOverrides'] = {"item.title":"件名（上書き）"}
```

- `'i18n.labelOverrides'` は入れ子になり、フラットなキーは無い
- 入れ子の中の `item.title` はドット付きのまま（展開されるのは最上位だけ）
- 比較用の `i18n_locale`（ドット無し）はフラットなまま

## ファイル

| ファイル | 役割 |
|---|---|
| `overlay/routes/web.php` | `Inertia::share('i18n.labelOverrides', …)` と比較用の `i18n_locale` を置き、`Inertia::render` を返すルート |
| `overlay/tests/Feature/DotKeyPropsTest.php` | `X-Inertia: true` で取って props を STDERR に出すテストと、記事の「直ったことの確かめ方」の 2 つの assert を置いたテスト |
| `Dockerfile` | `php:8.3-cli` + composer |
| `setup.sh` / `run.sh` / `clean.sh` | 上の「使い方」 |

## 記事との違い

- 記事の環境は `HandleInertiaRequests::share()` で配っていました。ここではルートの中で `Inertia::share()` を呼んでいますが、props を組む経路は同じです
- 画面（Vue）側は再現に含めていません。フラットに引けないことは、サーバーが返す props の形で分かります
- Vue も Vite のビルドも root view（`app.blade.php`）も要りません。`X-Inertia: true` を付けて GET すると、inertia-laravel の `Response::toResponse()` が view を描く前に JSON を返すためです（ヘッダー無しで取ると root view が無く 500 になります）
