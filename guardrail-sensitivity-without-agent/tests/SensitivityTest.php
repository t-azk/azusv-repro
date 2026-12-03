<?php

declare(strict_types=1);

namespace Tests;

use App\Judge;
use App\Seed;
use App\Workspace;
use PHPUnit\Framework\TestCase;

/**
 * 判定の 3 値（検出した／別の理由で赤／鈍い）と、目印の付け方で「別の理由で赤」が「検出した」に化けること。
 */
final class SensitivityTest extends TestCase
{
    private Judge $judge;

    /** @var array<string, Seed> */
    private array $seeds;

    private Workspace $ws;

    protected function setUp(): void
    {
        $this->judge = new Judge(require __DIR__.'/../gates.php');
        $this->seeds = require __DIR__.'/../seeds.php';
        $this->ws = Workspace::fromFixture(__DIR__.'/../fixtures/repo');
    }

    protected function tearDown(): void
    {
        $this->ws->dispose();
    }

    public function test_違反を当てなければ_検査は緑(): void
    {
        $gates = require __DIR__.'/../gates.php';
        exec('cd '.escapeshellarg($this->ws->path).' && ( '.$gates['drift'].' ) 2>&1', $lines, $exit);

        $this->assertSame(0, $exit, implode("\n", $lines));
    }

    public function test_違反の差分を当てると_検査が赤で目印あり_検出した(): void
    {
        $this->assertSame('検出した', $this->judge->judge($this->seeds['hand-edit'], $this->ws));
    }

    public function test_検査を鈍くした版では_違反しても緑_鈍い(): void
    {
        $this->assertSame('鈍い', $this->judge->judge($this->seeds['hand-edit-on-lenient-gate'], $this->ws));
    }

    public function test_生成器が落ちる状態では_赤だが目印なし_別の理由で赤(): void
    {
        $this->breakGenerator();

        $this->assertSame('別の理由で赤', $this->judge->judge($this->seeds['hand-edit'], $this->ws));
    }

    public function test_目印をクラス名にしていると_生成器が落ちただけの赤が_検出した扱いに化ける(): void
    {
        $this->breakGenerator();

        $this->assertSame('検出した', $this->judge->judge($this->seeds['hand-edit-marker-is-class-name'], $this->ws));
    }

    public function test_差分の当て先が無ければ_測れていない(): void
    {
        unlink($this->ws->path.'/src/Generated/Item.php');

        $this->assertSame('測れていない', $this->judge->judge($this->seeds['hand-edit'], $this->ws));
    }

    public function test_同じ入力を3回当てても_結果は同じ(): void
    {
        $results = [];
        for ($i = 0; $i < 3; $i++) {
            $ws = Workspace::fromFixture(__DIR__.'/../fixtures/repo');
            $results[] = $this->judge->judge($this->seeds['hand-edit'], $ws);
            $ws->dispose();
        }

        $this->assertSame(['検出した', '検出した', '検出した'], $results);
    }

    /** 検査の前段（生成器）が落ちる状態を作る。定義に未対応の型を書く */
    private function breakGenerator(): void
    {
        $path = $this->ws->path.'/definition.php';
        file_put_contents($path, str_replace("'price' => 'int'", "'price' => 'money'", file_get_contents($path)));
    }
}
