<?php
declare(strict_types=1);

namespace Samples\Before;

use App\Attributes\AuditExempt;
use App\Attributes\RequiresAuthorization;
use App\Attributes\RequiresTransaction;

/**
 * 反転前の生成物。免除（#[AuditExempt]）を宣言している。
 * docblock にも #[AuditExempt] と書いてあるが、括弧なしなので、引数つきの形を探す assert にはマッチしない。
 */
final class StoreAction
{
    #[RequiresTransaction]
    #[RequiresAuthorization]
    #[AuditExempt('下書きの保存で、確定操作は別のメソッドが記録する')]
    public function execute(array $input): array
    {
        return $input;
    }
}
