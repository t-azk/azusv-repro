<?php

declare(strict_types=1);

namespace Tests;

use App\Done;
use App\Judge;
use App\Task;
use InvalidArgumentException;

/**
 * 較正と、タスク定義の縛り。記事の「あと 2 つ、同時に決めたこと」。
 */
final class CalibrationTest extends JudgeTestCase
{
    public function test_模範解答が達成の条件と検査の両方を通る_CALIBRATED(): void
    {
        $this->assertSame('CALIBRATED', Judge::calibrate($this->task, $this->ws));
    }

    public function test_条件を書き間違えたタスクは_模範解答で_BROKEN_になり_エージェントの全敗には見えない(): void
    {
        $wrong = new Task(
            id: 'T01-wrong',
            prompt: $this->task->prompt,
            checks: $this->task->checks,
            done: [new Done('issues.yaml', 'status: todo', gone: true)],  // ISSUE-3 の todo も消えないと達成にならない＝書き間違い
            reference: $this->task->reference,
        );

        $this->assertSame('BROKEN: 模範解答が達成の条件を満たさない（条件の側が狂っている）', Judge::calibrate($wrong, $this->ws));
    }

    public function test_達成の条件が無いタスクは作れない(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Task(id: 'T99', prompt: 'x', checks: [], done: [], reference: fn () => null);
    }
}
