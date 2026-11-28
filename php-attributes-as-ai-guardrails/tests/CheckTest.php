<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

/** check.php を実際に実行して、出力と終了コードを固定する */
final class CheckTest extends TestCase
{
    /** @return array{0: int, 1: string} */
    private function runCheck(string ...$files): array
    {
        $cmd = PHP_BINARY . ' ' . escapeshellarg(dirname(__DIR__) . '/check.php');
        foreach ($files as $f) {
            $cmd .= ' ' . escapeshellarg(dirname(__DIR__) . '/samples/' . $f);
        }
        exec($cmd, $lines, $code);
        return [$code, implode("\n", $lines)];
    }

    public function test_違反サンプルは3件で赤(): void
    {
        [$code, $out] = $this->runCheck('ItemAction.php');
        $this->assertSame(1, $code);
        $this->assertSame(
            "FAIL AUDIT_DECLARED_BUT_NOT_CALLED  update()    fix: record() を呼ぶか、免除を宣言する\n" .
            "FAIL UNDECLARED_AUDIT_INTENT        delete()    fix: #[MustAudit] か #[AuditExempt(理由)] を宣言する\n" .
            "FAIL EXEMPT_REASON_INSUFFICIENT     restore()   fix: 免除理由を 15 字以上で、何が業務操作でないのかが分かるように書く\n" .
            "3 violation(s)",
            $out,
        );
    }

    public function test_直した版は0件で緑(): void
    {
        [$code, $out] = $this->runCheck('ItemActionFixed.php');
        $this->assertSame(0, $code);
        $this->assertSame('0 violation(s)', $out);
    }

    public function test_対象0件も緑になる_何も検査していない(): void
    {
        [$code, $out] = $this->runCheck('NoTarget.php');
        $this->assertSame(0, $code);
        $this->assertSame('0 violation(s)', $out);
    }

    public function test_無いファイルは緑にせずexit2(): void
    {
        [$code, $out] = $this->runCheck('Nope.php');
        $this->assertSame(2, $code);
        $this->assertSame('', $out);
    }

    public function test_コメントアウトしたrecordは呼び出しに数えない(): void
    {
        [, $out] = $this->runCheck('ItemAction.php');
        $this->assertStringContainsString('AUDIT_DECLARED_BUT_NOT_CALLED  update()', $out);
    }
}
