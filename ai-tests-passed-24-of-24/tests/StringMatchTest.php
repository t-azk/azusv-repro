<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

/**
 * 記事 §1「コメントの文字列で通っていた」。
 * ファイルの中身を文字列にして '#[AuditExempt(' を探す assert は、免除属性を消した反転後の生成物でも通る。
 * docblock の案内文が引数つきの形で書いてあるため。
 */
final class StringMatchTest extends TestCase
{
    public function test_反転前_免除属性が付いているので通る(): void
    {
        $src = (string) file_get_contents(dirname(__DIR__) . '/samples/Before/StoreAction.php');
        $this->assertStringContainsString('#[AuditExempt(', $src);
    }

    public function test_反転後_免除属性は消えているのにコメントのせいで通る_偽の緑(): void
    {
        $src = (string) file_get_contents(dirname(__DIR__) . '/samples/After/StoreAction.php');
        $this->assertStringContainsString('#[AuditExempt(', $src);          // 通ってしまう
        $this->assertStringNotContainsString("    #[AuditExempt(", $src);   // 実際の宣言行（インデントつき）は無い
    }
}
