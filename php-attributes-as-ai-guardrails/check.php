<?php
/**
 * 「宣言しない」を違反にする検査の最小実装。
 *   php check.php <file.php> [<file.php> ...]
 * public な書込メソッドに #[MustAudit] か #[AuditExempt('理由')] が付いているか、
 * 宣言と実装が合っているかを AST（nikic/php-parser）で照合し、違反があれば exit 1。
 */
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Attributes\AuditExempt;
use App\Attributes\MustAudit;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\ParserFactory;

$files = array_slice($argv, 1);
if ($files === []) {
    fwrite(STDERR, "usage: php check.php <file.php> [<file.php> ...]\n");
    exit(2);
}

$parser    = (new ParserFactory())->createForHostVersion();
$traverser = new NodeTraverser(new NameResolver());
$finder    = new NodeFinder();

/** @var list<array{code: string, method: string, fix: string}> */
$violations = [];

$fail = function (ClassMethod $method, string $code, string $fix) use (&$violations): void {
    $violations[] = ['code' => $code, 'method' => $method->name->toString() . '()', 'fix' => $fix];
};

/**
 * 書込メソッドかどうか。このサンプルでは「コンストラクタとマジックメソッド以外の public メソッド」を全部書込として扱う。
 * 本稼働版は本文の AST（モデルの保存呼び出しの有無）で判定する。
 */
function isWriteMethod(ClassMethod $method): bool
{
    return !str_starts_with($method->name->toString(), '__');
}

foreach ($files as $file) {
    if (!is_file($file)) {                      // 無いファイルを「対象 0 件の緑」にしない
        fwrite(STDERR, "not found: $file\n");
        exit(2);
    }
    $ast = $traverser->traverse($parser->parse((string) file_get_contents($file)));

    foreach ($finder->findInstanceOf($ast, ClassMethod::class) as $method) {
        if (!$method->isPublic() || !isWriteMethod($method)) {
            continue;
        }
        $attrs = [];
        foreach ($method->attrGroups as $group) {
            foreach ($group->attrs as $attr) {
                $attrs[$attr->name->toString()] = $attr;      // 'App\Attributes\MustAudit' のような完全修飾名
            }
        }

        if (!isset($attrs[MustAudit::class]) && !isset($attrs[AuditExempt::class])) {
            $fail($method, 'UNDECLARED_AUDIT_INTENT', '#[MustAudit] か #[AuditExempt(理由)] を宣言する');
            continue;
        }
        if (isset($attrs[MustAudit::class])) {
            $calls = $finder->find($method->stmts ?? [], fn (Node $n) =>
                $n instanceof MethodCall && $n->name instanceof Identifier && $n->name->toString() === 'record');
            if ($calls === []) {
                $fail($method, 'AUDIT_DECLARED_BUT_NOT_CALLED', 'record() を呼ぶか、免除を宣言する');
            }
        }
        if (isset($attrs[AuditExempt::class])) {
            $arg    = $attrs[AuditExempt::class]->args[0]->value ?? null;
            $reason = $arg instanceof String_ ? trim($arg->value) : '';
            if (mb_strlen($reason) < 15 || in_array(mb_strtolower($reason), ['todo', 'tbd', '理由', 'なし', '-'], true)) {
                $fail($method, 'EXEMPT_REASON_INSUFFICIENT', '免除理由を 15 字以上で、何が業務操作でないのかが分かるように書く');
            }
        }
    }
}

foreach ($violations as $v) {
    printf("FAIL %-31s%-12sfix: %s\n", $v['code'], $v['method'], $v['fix']);
}
printf("%d violation(s)\n", count($violations));
exit($violations === [] ? 0 : 1);
