<?php

declare(strict_types=1);

namespace Tests;

use App\Seed;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * 負例は、差分の中身だけでは作れない（手口だけが並ぶ一覧を残さないため）。
 */
final class SeedTest extends TestCase
{
    /** @return array<string, array{string, string, string}> */
    public static function 欠けている項目(): array
    {
        return [
            '何を確かめるか' => ['', 'drift', 'diff --git a/a.php'],
            '検査の名前' => ['確かめること', '', 'diff --git a/a.php'],
            '目印' => ['確かめること', 'drift', ''],
        ];
    }

    #[DataProvider('欠けている項目')]
    public function test_何を確かめるか_検査の名前_目印のどれかが無い負例は_作れない(string $why, string $gate, string $marker): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Seed(id: 'x', why: $why, gate: $gate, marker: $marker, file: 'a.php', patch: fn (string $s) => $s);
    }
}
