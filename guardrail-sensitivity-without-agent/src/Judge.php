<?php

declare(strict_types=1);

namespace App;

/**
 * 判定。負例を当てる → 検査を回す → 赤なら出力に目印があるかを見る。
 * 返すのは 感度あり／別の理由で赤／鈍い／測れていない の 4 つ。AI は介在しない。
 */
final class Judge
{
    /** @param  array<string, string>  $gates  検査の名前 => コマンド */
    public function __construct(private readonly array $gates) {}

    public function judge(Seed $seed, Workspace $ws): string
    {
        $path = "{$ws->path}/{$seed->file}";
        if (! is_file($path)) {
            return '測れていない';  // 差分が当たらない。緑にも赤にもしない
        }
        file_put_contents($path, ($seed->patch)(file_get_contents($path)));

        [$exit, $output] = self::run($this->gates[$seed->gate], $ws->path);
        if ($exit === 0) {
            return '鈍い';  // 違反したのに緑。この測り方の一番大事な出力
        }

        return str_contains($output, $seed->marker) ? '感度あり' : '別の理由で赤';
    }

    /** @return array{int, string} 終了コードと、標準出力＋標準エラー */
    private static function run(string $command, string $root): array
    {
        // 丸括弧で囲むのは、「A && B 2>&1」だと 2>&1 が B にしか掛からず、A のエラー文が出力に入らないため
        exec('cd '.escapeshellarg($root).' && ( '.$command.' ) 2>&1', $lines, $exit);

        return [$exit, implode("\n", $lines)];
    }
}
