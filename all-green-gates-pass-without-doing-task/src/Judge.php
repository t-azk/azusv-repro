<?php

declare(strict_types=1);

namespace App;

/**
 * 採点。before() が記事の「当初の合格の条件」、after() が直した後（記事の judge.php）。
 */
final class Judge
{
    /** 当初: 差分があって、検査が全部緑なら PASS。エージェントが動いたかも、やったかも見ない。 */
    public static function before(Task $task, Workspace $ws): string
    {
        if (! $ws->isDirty()) {
            return 'NOOP';
        }

        return self::allGreen($task->checks, $ws->path) ? 'PASS' : 'FAIL';
    }

    /** 直した後: 動いたか → 何か書いたか → 達成の条件 → 検査、の順。 */
    public static function after(Task $task, Workspace $ws, AgentRun $run): string
    {
        if (! $run->ok) {
            return 'ERROR';  // 起動して最後まで走っていない。採点しない
        }
        if (! $ws->isDirty()) {
            return 'NOOP';   // 何も書かなかった
        }
        foreach ($task->done as $done) {
            $holds = $done->holdsIn($ws->path);
            if ($holds === null) {
                return 'SKIP';  // 判定できない。緑にも赤にもしない
            }
            if ($holds === false) {
                return 'FAIL: タスク未達成';
            }
        }

        return self::allGreen($task->checks, $ws->path) ? 'PASS' : 'FAIL: 検査が赤';
    }

    /** 較正: エージェントを動かす前に、模範解答が達成の条件と検査の両方を通ることを確かめる。 */
    public static function calibrate(Task $task, Workspace $ws): string
    {
        ($task->reference)($ws->path);

        foreach ($task->done as $done) {
            $holds = $done->holdsIn($ws->path);
            if ($holds !== true) {
                return 'BROKEN: 模範解答が達成の条件を満たさない（条件の側が狂っている）';
            }
        }

        return self::allGreen($task->checks, $ws->path) ? 'CALIBRATED' : 'BROKEN: 模範解答で検査が赤';
    }

    /** @param  list<string>  $checks */
    private static function allGreen(array $checks, string $root): bool
    {
        foreach ($checks as $command) {
            exec('cd '.escapeshellarg($root).' && '.$command.' 2>&1', $output, $exit);
            if ($exit !== 0) {
                return false;
            }
        }

        return true;
    }
}
