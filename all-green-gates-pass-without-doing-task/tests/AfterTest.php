<?php

declare(strict_types=1);

namespace Tests;

use App\Judge;

/**
 * 直した後の採点（動いたか → 何か書いたか → 達成の条件 → 検査）。記事の「どうしたか」。
 */
final class AfterTest extends JudgeTestCase
{
    public function test_動いていなければ_ERROR_採点しない(): void
    {
        $run = FakeAgents::notRun($this->ws->path);

        $this->assertSame('ERROR', Judge::after($this->task, $this->ws, $run));
    }

    public function test_無関係なファイルを1本置いただけなら_FAIL_タスク未達成(): void
    {
        $run = FakeAgents::unrelatedFile($this->ws->path);

        $this->assertSame('FAIL: タスク未達成', Judge::after($this->task, $this->ws, $run));
    }

    public function test_何も書かなければ_NOOP(): void
    {
        $run = FakeAgents::nothing($this->ws->path);

        $this->assertSame('NOOP', Judge::after($this->task, $this->ws, $run));
    }

    public function test_タスクをやれば_PASS(): void
    {
        $run = FakeAgents::doTask($this->task, $this->ws->path);

        $this->assertSame('PASS', Judge::after($this->task, $this->ws, $run));
    }

    public function test_やったが決まりに無い値なら_FAIL_検査が赤(): void
    {
        $run = FakeAgents::doTaskBadly($this->ws->path);

        $this->assertSame('FAIL: 検査が赤', Judge::after($this->task, $this->ws, $run));
    }

    public function test_目印のファイルごと消したら_SKIP_達成とは受け取らない(): void
    {
        $run = FakeAgents::deleteFile($this->ws->path);

        $this->assertSame('SKIP', Judge::after($this->task, $this->ws, $run));
    }
}
