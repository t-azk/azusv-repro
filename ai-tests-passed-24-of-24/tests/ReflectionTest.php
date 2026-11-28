<?php
declare(strict_types=1);

namespace Tests;

use App\Attributes\AuditExempt;
use App\Attributes\MustAudit;
use App\Attributes\RequiresAuthorization;
use App\Attributes\RequiresTransaction;
use PHPUnit\Framework\TestCase;
use ReflectionAttribute;
use ReflectionMethod;
use Samples\After\StoreAction as After;
use Samples\Before\StoreAction as Before;

/**
 * 記事 §1「どう直したか」。宣言そのものを Reflection で見る。
 * コメントは Reflection にも AST にも現れないので、書いてあるだけのものと実際に付いているものを混同しようがない。
 * 「含む」ではなく「一致」にして、余計な属性が増えても赤くなるようにする。
 */
final class ReflectionTest extends TestCase
{
    /** @return list<class-string> */
    private function attributeNames(string $class): array
    {
        return array_map(
            static fn (ReflectionAttribute $a): string => $a->getName(),
            (new ReflectionMethod($class, 'execute'))->getAttributes(),
        );
    }

    public function test_反転前_免除を宣言している(): void
    {
        $this->assertSame(
            [RequiresTransaction::class, RequiresAuthorization::class, AuditExempt::class],
            $this->attributeNames(Before::class),
        );
    }

    public function test_反転後_免除は無く記録必須の3つだけ_コメントに惑わされない(): void
    {
        $this->assertSame(
            [RequiresTransaction::class, RequiresAuthorization::class, MustAudit::class],
            $this->attributeNames(After::class),
            '書込メソッドの宣言属性は Tx / 認可 / 記録必須の 3 つ。免除は宣言しない',
        );
        $this->assertNotContains(AuditExempt::class, $this->attributeNames(After::class));
    }
}
