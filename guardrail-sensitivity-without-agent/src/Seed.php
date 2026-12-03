<?php

declare(strict_types=1);

namespace App;

use Closure;
use InvalidArgumentException;

/**
 * 負例 1 件（わざと違反する差分）。差分の中身だけでは作れず、
 * 「何を確かめるか」「止めるはずの検査の名前」「赤の出力に現れるはずの目印」の 3 つが要る。
 */
final class Seed
{
    /**
     * @param  Closure(string $content): string  $patch  ファイルの中身を受け取り、違反した中身を返す
     */
    public function __construct(
        public readonly string $id,
        public readonly string $why,
        public readonly string $gate,
        public readonly string $marker,
        public readonly string $file,
        public readonly Closure $patch,
    ) {
        if ($why === '' || $gate === '' || $marker === '') {
            throw new InvalidArgumentException("{$id}: 何を確かめるか・検査の名前・目印の 3 つが要ります");
        }
    }
}
