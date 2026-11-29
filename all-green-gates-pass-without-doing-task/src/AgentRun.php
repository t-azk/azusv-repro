<?php

declare(strict_types=1);

namespace App;

/**
 * エージェントを 1 回動かした結果。判定に使うのは ok だけ。turns は「動いた証拠」として記録に残す。
 */
final class AgentRun
{
    public function __construct(
        public readonly bool $ok,   // 起動して最後まで走ったか
        public readonly int $turns = 0,
    ) {}
}
