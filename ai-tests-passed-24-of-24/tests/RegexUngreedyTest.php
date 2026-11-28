<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

/**
 * 参考: 記事 §4「ものさしが狂っていた」の最小再現。
 * /U（PCRE_UNGREEDY）は貪欲と非貪欲を反転させるので、*? と書いた非貪欲が貪欲になり、後ろの呼び出しまで巻き込んで消す。
 * 置換件数はどちらも 1 なので「1 箇所消せた」ように見える。歯止めは「有無」でなく「量」で測る。
 */
final class RegexUngreedyTest extends TestCase
{
    private string $src = "record(\n  'a'\n);\nsave(\n  'b'\n);\n";
    private string $pattern = '/record\(.*?\);\n/s';

    public function test_U無し_recordだけ消えてsaveが残る(): void
    {
        $rest = preg_replace($this->pattern, '', $this->src, 1, $count);
        $this->assertSame(1, $count);
        $this->assertSame("save(\n  'b'\n);\n", $rest);
    }

    public function test_U付き_saveまで消えるのにcountは1のまま(): void
    {
        $rest = preg_replace($this->pattern . 'U', '', $this->src, 1, $count);
        $this->assertSame(1, $count);
        $this->assertSame('', $rest);
    }

    public function test_量で測る歯止め_削れた行数が3行ちょうど(): void
    {
        $stripped = preg_replace($this->pattern, '', $this->src, 1, $count);   // /U は付けない
        $this->assertSame(1, $count, 'record 呼出の除去が 1 箇所で当たること');
        $this->assertSame(3, substr_count($this->src, "\n") - substr_count($stripped, "\n"), '削れたのは record ブロックの 3 行ちょうど');
    }
}
