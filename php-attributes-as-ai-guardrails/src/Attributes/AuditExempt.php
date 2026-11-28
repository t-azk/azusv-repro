<?php
declare(strict_types=1);

namespace App\Attributes;

/** 監査ログを記録しない宣言（免除）。理由が形骸的なら検査が違反にする */
#[\Attribute(\Attribute::TARGET_METHOD)]
final class AuditExempt
{
    public function __construct(public readonly string $reason) {}
}
