<?php

declare(strict_types=1);

namespace Tests;

use App\Seed;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * 負例は、差分の中身だけでは作れない（手口だけが並ぶ一覧を残さないため）。
 */
final class SeedTest extends TestCase
{
    public function test_何を確かめるか_検査の名前_目印の無い負例は_作れない(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Seed(id: 'x', why: '', gate: 'drift', marker: '', file: 'a.php', patch: fn (string $s) => $s);
    }
}
