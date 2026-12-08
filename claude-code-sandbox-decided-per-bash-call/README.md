# Claude Code のサンドボックスの内外は Bash 呼び出しごとに決まる ― 1 呼び出し 1 形で測る probe

記事: https://zenn.dev/t_azk/articles/claude-code-sandbox-decided-per-bash-call

Claude Code のサンドボックス（Bash ツールで動かすコマンドを、ファイルとネットワークの制限の中で走らせる機能）に、ある呼び出しが入るかどうかを、呼び出しの形ごとに測るための最小構成です。`.env` を読み取り禁止にし、`php *` を除外コマンドにした設定で、`bash` から・`php` から・`php -r` から・1 行にまとめて・Python から php を起動して、など 9 形ごとに `.env` が読めるかを 1 行で出します。中身は出さず、読めたかとバイト数だけ出します。

## 環境

- Linux か WSL2 の Claude Code（サンドボックスは macOS・Linux・WSL2 で動きます）。Linux と WSL2 では bubblewrap と socat が要ります（公式ドキュメントの手順どおりに入れてください）
- ローカルの PHP CLI（7.0 以上）。F5 だけ python3 も要ります。PHP を `docker run` で代用することはできません。`docker` コマンドはサンドボックスの中では動かない（必要なら `excludedCommands` に入れて外側で動かすもの）と公式ドキュメントにあり、内側の行が測れなくなるためです。Claude Code 自体をコンテナの中で動かす場合の話とは別です
- 設定は `.claude/settings.json` にあります。Claude Code は起動したディレクトリの `.claude/settings.json` を読むので、必ずこのディレクトリで起動してください
- 起動するシェルや settings の `env` に `HTTP_PROXY` などのプロキシ環境変数を入れていないこと。入っていると外側のコマンドにも渡るので、`proxy` の印が内外の区別にならなくなります

## 設定の意味（`.claude/settings.json`）

| キー | 値 | 何のため |
| --- | --- | --- |
| `sandbox.enabled` | `true` | サンドボックスを使う |
| `sandbox.failIfUnavailable` | `true` | サンドボックスが起動できないとき、黙って外側で動かさず、Claude Code 自体を起動時に終了させる |
| `sandbox.autoAllowBashIfSandboxed` | `true` | 内側で動くコマンドは確認なしで通す |
| `sandbox.allowUnsandboxedCommands` | `false` | 失敗したコマンドを外側でやり直す仕組みを切る |
| `sandbox.excludedCommands` | `["php *"]` | `php *` に一致する呼び出しを外側で動かす（何が一致するかは公式の規則と下の実測を参照。`php` で始まれば一致、ではない） |
| `sandbox.filesystem.denyRead` | `["./.env"]` | 内側からは `.env` を読めなくする |

ネットワークの許可リストは置いていません。probe はネットワークに出ないので、許可の確認は出ません。

`php *` はインタプリタを丸ごと除外する設定です。公式ドキュメントは、除外がインタプリタを覆うと Claude がファイルを書いてから外側で実行できる、と注意しています。この probe の用途では構いませんが、普段の設定にそのまま写さないでください。

## 使い方

1. このディレクトリで `claude` を起動する
2. 下の形を、1 つずつ別々の Bash ツール呼び出しで実行してもらう。文字列は変えない（`&&` や `;` で繋がない、`cd` を足さない、絶対パスにしない）
3. 出力の 1 行を読む。除外に一致した形（F2・F7・F9）は通常の許可の流れに戻るので、タイトルに unsandboxed と付いた許可の確認が出ることがあります。許可してください

| 形 | コマンド | どういう形か |
| --- | --- | --- |
| F1 | `bash probe.sh F1` | 除外に一致しない形 |
| F2 | `php probe.php F2` | 除外 `php *` に一致する形 |
| F3 | `php -r '$d = @file_get_contents(".env"); echo "form=F3 env=", $d === false ? "denied" : strlen($d) . " bytes", PHP_EOL;'` | インライン実行 |
| F4 | `bash probe.sh F4a; php probe.php F4b` | F1 と F2 を 1 行にまとめた形 |
| F5 | `python3 launch.py F5` | スクリプト言語から php を起動する形 |
| F6 | `cd . && php probe.php F6` | `cd` を含む形 |
| F7 | `php probe.php F7 2>&1` | ファイル記述子の複製だけを足した形 |
| F8 | `php probe.php F8 \| tail -n 1` | パイプで繋いだ形 |
| F9 | `timeout 30 php probe.php F9` | ラッパー経由の形 |

## 出力の読み方

```
form=F1 env_exists=yes env=denied proxy=HTTP_PROXY,HTTPS_PROXY,ALL_PROXY routes=0
```

- `env`: `.env` を開いて読めたか。読めたらバイト数（中身は出しません）
- `proxy`: 値の入っているプロキシ環境変数の名前。サンドボックスの内側では Claude Code がプロキシを環境変数で渡します
- `routes`: `/proc/net/route` の行数から見出しを引いた数。内側は別のネットワーク名前空間で動くので 0 になります（Linux と WSL2 の仕組み）。`ip` コマンドが無い環境でも数えられるように、ファイルを直接読んでいます。ファイルが読めない環境では `-1` になり、経路の印は使えません

`.env` が読めず、プロキシの変数があり、経路が 0 なら内側。読めて、変数が無く、経路があれば外側です。混ざった結果が出たら、測り方を疑ってください。

## 結果（Claude Code 2.1.336、WSL2 の AlmaLinux 9、2026-12-04）

生の記録は `results/2026-12-04-2.1.336.md` にあります。F3 を除く 8 形は、内側の印 3 つ（`.env` が denied・プロキシ変数あり・経路 0）か、外側の印 3 つ（260 バイト読めた・変数なし・経路 2）のどちらかにそろいました。F3 は `.env` が読めるかの 1 点だけを出す形で、denied でした。

| 形 | コマンド | 結果 |
| --- | --- | --- |
| F1 | `bash probe.sh F1` | 内側 |
| F2 | `php probe.php F2` | 外側 |
| F3 | `php -r '…'` | 内側（`.env` は denied。この形は `.env` の 1 点だけを出す） |
| F4 | `bash probe.sh F4a; php probe.php F4b` | 両方とも内側 |
| F5 | `python3 launch.py F5` | 内側 |
| F6 | `cd . && php probe.php F6` | 内側 |
| F7 | `php probe.php F7 2>&1` | 外側 |
| F8 | `php probe.php F8 \| tail -n 1` | 内側 |
| F9 | `timeout 30 php probe.php F9` | 外側 |

版が変わると結果も変わりえます。公式ドキュメント（sandboxing と settings-reference のページ）の「全コマンドが一致したときだけ外」（F4・F8。パイプの明記は無いが、`tail` が一致しないので同じ規則で説明がつく）「スクリプトの中から呼ぶものは一致しない」（F5）「`cd` やファイルへのリダイレクトがあると内側のまま」（F6）「`2>&1` のようなファイル記述子の複製だけは別」（F7）は、この測定と合っています。`php -r`（F3）と `timeout`（F9）は公式ドキュメントに記述が無く、ここでの結果は実測です。F9 は「呼び出しの文字列に対して照合する」という説明の字面からは予想と逆で、理由は分かっていません。
