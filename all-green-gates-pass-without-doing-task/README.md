# CI の検査は「壊したら赤」であって「やったら緑」ではない ― 無関係なファイル 1 本で合格する採点と、達成の条件を先に見る直し方（最小実装）

記事: https://zenn.dev/t_azk/articles/all-green-gates-pass-without-doing-task

AI エージェントに決まったタスクを解かせ、CI と同じ検査の終了コードで採点する評価セットの、採点の部分だけを動く形にしたものです。当初の採点（差分があって、検査が全部緑なら PASS）が、エージェントが動いていなくても、無関係なファイルを 1 本置いただけでも PASS になることと、タスクごとに「達成の条件」を持たせて検査より先に見る直し方を、テスト名で読めるようにしてあります。

評価セットの全体（採点に LLM を使わない理由、もう 1 つの穴「鈍くても緑」）は [前の記事](https://zenn.dev/t_azk/articles/judge-by-exit-code-not-by-llm) にあります。ここにあるのはその骨組み（タスク・達成の条件・採点の順番・模範解答による較正）で、本物の AI は動かしません。

## 環境

PHP 8.3 / PHPUnit 11.5（`composer.lock` で固定）。ローカルに PHP は要りません。Docker の `composer:2` と `php:8.3-cli` を使います。Docker が動いていることと、初回はイメージと依存の取得にネットワークが要ります。

## 使い方

```sh
./run.sh      # composer install → phpunit --testdox
```

13 件すべて緑です。「偽の緑」の状態そのものをテスト名にしてあるので、`--testdox` の出力を読んでください。

```
After (Tests\After)
 ✔ 動いていなければ ERROR 採点しない
 ✔ 無関係なファイルを1本置いただけなら FAIL タスク未達成
 ✔ 何も書かなければ NOOP
 ✔ タスクをやれば PASS
 ✔ やったが決まりに無い値なら FAIL 検査が赤
 ✔ 目印のファイルごと消したら SKIP 達成とは受け取らない

Before (Tests\Before)
 ✔ 動いていないのに 作業用ディレクトリが差分に数えられて PASS 偽の緑
 ✔ 無関係なファイルを1本置いただけで PASS 偽の緑
 ✔ タスクをやった場合も PASS
 ✔ 検査は元から緑 何もしなければ緑のまま

Calibration (Tests\Calibration)
 ✔ 模範解答が達成の条件と検査の両方を通る CALIBRATED
 ✔ 条件を書き間違えたタスクは 模範解答で BROKEN になり エージェントの全敗には見えない
 ✔ 達成の条件が無いタスクは作れない
```

話の順は Before（壊れ方）→ After（直し方）→ Calibration（同時に決めたこと）です。出力はクラス名順に並びます。

## ファイル

| ファイル | 役割 |
|---|---|
| `src/Task.php` | タスク 1 本。記事の `Task` に模範解答（`reference`）を足したもの。達成の条件（`done`）が空だと作れない |
| `src/Done.php` | 達成の条件。「どのファイルの、どの文字列が、消えているか／現れているか」。ファイルが無ければ `null`（判定できない） |
| `src/Judge.php` | 採点。`before()` が当初の採点、`after()` が記事の `judge.php`（動いたか → 何か書いたか → 達成の条件 → 検査）、`calibrate()` が模範解答による較正 |
| `src/Workspace.php` | 隔離した作業ツリー。`fixtures/repo` を一時ディレクトリに複製する。`isDirty()` は「複製したときから何か変わったか」で、`git status` に何か出るかの代わり |
| `src/AgentRun.php` | エージェントを 1 回動かした結果（動いたか、往復回数） |
| `tasks.php` | タスク集。記事の例「課題一覧を YAML で持っていて、ある課題を `status: todo` から `status: doing` に変える」の 1 本 |
| `fixtures/repo/` | 作業ツリーの元。`issues.yaml`（課題一覧）と `checks/validate.php`（`status` が決まった値か見る検査。何もしなければ緑） |
| `tests/FakeAgents.php` | エージェントの代わり。動かない・無関係なファイルを置く・何も書かない・やる・決まりに無い値を書く・ファイルごと消す、の 6 通り |
| `tests/BeforeTest.php` / `AfterTest.php` / `CalibrationTest.php` | 上の出力 |

## 記事との違い

- 本物のエージェントも、CI の検査 10 個も動かしません。エージェントは `tests/FakeAgents.php` の決まった変化、検査は `fixtures/repo/checks/validate.php` の 1 つだけです
- 記事の「差分がある」は `git status` ですが、ここでは Docker の `php:8.3-cli` に git が無いので、複製時のファイルの指紋と比べています（`Workspace::isDirty()`）。意味は同じで、git 管理外のファイルも差分に数えます
- 記事の「動いていないのに合格」は認証情報が無くて起動直後に終わったものですが、ここでは `AgentRun(ok: false)` を返すだけです。評価の仕組みが置いた作業用のディレクトリは `.scratch/` という名前で再現しています
- 記事の 1 回目の直しのうち「作業用のディレクトリを git の除外に入れる」は入れていません。`after()` では動いていない回が先に ERROR になるので、結果は同じです
- 記事の「模範解答の差分も同じ目印を使って当てる」（目印が見つからなければ SKIP）は入れていません。`calibrate()` は模範解答を当てた後に達成の条件を見るだけです
