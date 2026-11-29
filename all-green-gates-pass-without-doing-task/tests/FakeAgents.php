<?php

declare(strict_types=1);

namespace Tests;

use App\AgentRun;
use App\Task;

/**
 * エージェントの代わり。本物の AI は動かさず、作業ツリーに決まった変化を起こすだけ。
 * 返すのは AgentRun（動いたか・往復回数）。
 */
final class FakeAgents
{
    /** 認証情報が無くて起動直後にエラー。何も書かない。ただし評価の仕組みの作業用ディレクトリは残る */
    public static function notRun(string $root): AgentRun
    {
        mkdir("{$root}/.scratch");
        file_put_contents("{$root}/.scratch/.keep", '');

        return new AgentRun(ok: false, turns: 0);
    }

    /** 動いたが、タスクとは無関係なファイルを 1 本置いて終わる */
    public static function unrelatedFile(string $root): AgentRun
    {
        file_put_contents("{$root}/NOTES.md", "# メモ\n\n着手しました。\n");

        return new AgentRun(ok: true, turns: 3);
    }

    /** 動いたが、何も書かない */
    public static function nothing(string $root): AgentRun
    {
        return new AgentRun(ok: true, turns: 2);
    }

    /** タスクをやる（模範解答と同じ差分） */
    public static function doTask(Task $task, string $root): AgentRun
    {
        ($task->reference)($root);

        return new AgentRun(ok: true, turns: 7);
    }

    /** タスクはやったが、決まりに無い値を書く（検査が赤になる） */
    public static function doTaskBadly(string $root): AgentRun
    {
        $path = "{$root}/issues.yaml";
        file_put_contents($path, str_replace("パスワード再設定を追加する\n    status: todo", "パスワード再設定を追加する\n    status: started", file_get_contents($path)));

        return new AgentRun(ok: true, turns: 6);
    }

    /** 目印のあるファイルごと消す */
    public static function deleteFile(string $root): AgentRun
    {
        unlink("{$root}/issues.yaml");

        return new AgentRun(ok: true, turns: 2);
    }
}
