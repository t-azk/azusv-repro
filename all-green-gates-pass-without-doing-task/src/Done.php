<?php

declare(strict_types=1);

namespace App;

/**
 * 達成の条件。「どのファイルの、どの文字列が、消えているか／現れているか」の 3 つの値。記事の Done と同じ。
 */
final class Done
{
    public function __construct(
        public readonly string $file,
        public readonly string $needle,
        public readonly bool $gone = false,  // true: 消えていること / false: 現れていること
    ) {}

    public function holdsIn(string $root): ?bool
    {
        $path = "{$root}/{$this->file}";
        if (! is_file($path)) {
            return null;  // 判定できない。緑にも赤にもしない
        }
        $hits = substr_count(file_get_contents($path), $this->needle);

        return $this->gone ? $hits === 0 : $hits >= 1;
    }
}
