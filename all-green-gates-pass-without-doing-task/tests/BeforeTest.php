<?php

declare(strict_types=1);

namespace Tests;

use App\Judge;

/**
 * 当初の採点（差分があって、検査が全部緑なら PASS）。記事の「起きたこと」。
 */
final class BeforeTest extends JudgeTestCase
{
    public function test_動いていないのに_作業用ディレクトリが差分に数えられて_PASS_偽の緑(): void
    {
        $run = FakeAgents::notRun($this->ws->path);

        $this->assertFalse($run->ok);
        $this->assertSame(0, $run->turns);
        $this->assertSame('PASS', Judge::before($this->task, $this->ws));
    }

    public function test_無関係なファイルを1本置いただけで_PASS_偽の緑(): void
    {
        FakeAgents::unrelatedFile($this->ws->path);

        $this->assertSame('PASS', Judge::before($this->task, $this->ws));
        $this->assertStringContainsString('status: todo', file_get_contents("{$this->ws->path}/features.yaml"));
    }

    public function test_タスクをやった場合も_PASS(): void
    {
        FakeAgents::doTask($this->task, $this->ws->path);

        $this->assertSame('PASS', Judge::before($this->task, $this->ws));
    }

    public function test_検査は元から緑_何もしなければ緑のまま(): void
    {
        exec('cd '.escapeshellarg($this->ws->path).' && php checks/validate.php', $out, $exit);

        $this->assertSame(0, $exit);
        $this->assertSame('NOOP', Judge::before($this->task, $this->ws));
    }
}
