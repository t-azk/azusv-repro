# Claude Code のサンドボックスの内外は Bash 呼び出しごとに決まる ― 1 呼び出し 1 形で測る probe

記事: https://zenn.dev/t_azk/articles/claude-code-sandbox-decided-per-bash-call

Claude Code のサンドボックス（Bash ツールで動かすコマンドを、ファイルとネットワークの制限の中で走らせる機能）に、ある呼び出しが入るかどうかを、呼び出しの形ごとに測るための最小構成です。`.env` を読み取り禁止にし、`php *` を除外コマンドにした設定で、`bash` から・`php` から・`php -r` から・1 行にまとめて・Python から php を起動して、の形ごとに `.env` が読めるかを 1 行で出します。中身は出さず、読めたかとバイト数だけ出します。

## 環境

- Linux か WSL2 の Claude Code（サンドボックスは macOS・Linux・WSL2 で動きます）。Linux と WSL2 では bubblewrap と socat が要ります（公式ドキュメントの手順どおりに入れてください）
- ローカルの PHP CLI。PHP を `docker run` で代用することはできません。`docker` コマンドはサンドボックスの中では動かない（必要なら `excludedCommands` に入れて外側で動かすもの）と公式ドキュメントにあり、内側の行が測れなくなるためです。Claude Code 自体をコンテナの中で動かす場合の話とは別です
- 設定は `.claude/settings.json` にあります。Claude Code は起動したディレクトリの `.claude/settings.json` を読むので、必ずこのディレクトリで起動してください

## 設定の意味（`.claude/settings.json`）

| キー | 値 | 何のため |
| --- | --- | --- |
| `sandbox.enabled` | `true` | サンドボックスを使う |
| `sandbox.failIfUnavailable` | `true` | サンドボックスが起動できないとき、黙って外側で動かさず拒否する |
| `sandbox.autoAllowBashIfSandboxed` | `true` | 内側で動くコマンドは確認なしで通す |
| `sandbox.allowUnsandboxedCommands` | `false` | 失敗したコマンドを外側でやり直す仕組みを切る |
| `sandbox.excludedCommands` | `["php *"]` | `php` で始まる呼び出しを外側で動かす |
| `sandbox.filesystem.denyRead` | `["./.env"]` | 内側からは `.env` を読めなくする |

ネットワークの許可リストは置いていません。probe はネットワークに出ないので、許可の確認は出ません。

## 使い方

1. このディレクトリで `claude` を起動する
2. 下の形を、1 つずつ別々の Bash ツール呼び出しで実行してもらう。文字列は変えない（`&&` や `;` で繋がない、`cd` を足さない、絶対パスにしない）
3. 出力の 1 行を読む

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
- `routes`: `/proc/net/route` の行数から見出しを引いた数。内側は別のネットワーク名前空間で動くので 0 になります。`ip` コマンドが無い環境でも数えられるように、ファイルを直接読んでいます

`.env` が読めず、プロキシの変数があり、経路が 0 なら内側。読めて、変数が無く、経路があれば外側です。混ざった結果が出たら、測り方を疑ってください。

## 結果（Claude Code 2.1.336、WSL2 の AlmaLinux 9、2026-12-04）

生の記録は `results/2026-12-04-2.1.336.md` にあります。9 形とも、内側の印 3 つ（`.env` が denied・プロキシ変数あり・経路 0）か、外側の印 3 つ（260 バイト読めた・変数なし・経路 2）のどちらかにそろいました。

| 形 | コマンド | 結果 |
| --- | --- | --- |
| F1 | `bash probe.sh F1` | 内側 |
| F2 | `php probe.php F2` | 外側 |
| F3 | `php -r '…'` | 内側（`.env` は denied） |
| F4 | `bash probe.sh F4a; php probe.php F4b` | 両方とも内側 |
| F5 | `python3 launch.py F5` | 内側 |
| F6 | `cd . && php probe.php F6` | 内側 |
| F7 | `php probe.php F7 2>&1` | 外側 |
| F8 | `php probe.php F8 \| tail -n 1` | 内側 |
| F9 | `timeout 30 php probe.php F9` | 外側 |

版が変わると結果も変わりえます。公式ドキュメントの「全コマンドが一致したときだけ外」「`cd` や リダイレクトがあると内側のまま」「`2>&1` は除外のまま」は、この測定と合っています。`php -r`・パイプ・`timeout` については公式ドキュメントに記述が無く、ここでの結果は実測です。
