<?php

declare(strict_types=1);

namespace App;

use Closure;
use InvalidArgumentException;

/**
 * 評価セットのタスク 1 本。記事の Task.php に、模範解答（reference）を足したもの。
 */
final class Task
{
    /**
     * @param  list<string>  $checks  回す検査（作業ツリーで実行するコマンド）。終了コード 0 が緑
     * @param  list<Done>  $done  やった結果として残る・消える目印
     * @param  Closure(string $root): void  $reference  模範解答。人が書いた差分を作業ツリーに当てる
     */
    public function __construct(
        public readonly string $id,
        public readonly string $prompt,
        public readonly array $checks,
        public readonly array $done,
        public readonly Closure $reference,
    ) {
        if ($done === []) {
            throw new InvalidArgumentException("{$id}: 達成の条件が要ります");
        }
    }
}
