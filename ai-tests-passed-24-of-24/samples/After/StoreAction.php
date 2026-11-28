<?php
declare(strict_types=1);

namespace Samples\After;

use App\Attributes\MustAudit;
use App\Attributes\RequiresAuthorization;
use App\Attributes\RequiresTransaction;
use App\AuditLog;

/**
 * 反転後の生成物。免除をやめて #[MustAudit] にし、record() を呼ぶ。
 * 免除属性はコードから消えているが、下の案内文が引数つきの形で逃げ道を説明している。
 *
 *  - 状態変更は既定で記録する（#[MustAudit] ＋ 下の record 呼出）。
 *    記録が業務的に不要なら #[AuditExempt('理由')] へ置換し、
 *    record 呼出と未使用になる依存も消すこと。
 */
final class StoreAction
{
    public function __construct(private readonly AuditLog $audit) {}

    #[RequiresTransaction]
    #[RequiresAuthorization]
    #[MustAudit]
    public function execute(array $input): array
    {
        $this->audit->record('stored', $input);
        return $input;
    }
}
