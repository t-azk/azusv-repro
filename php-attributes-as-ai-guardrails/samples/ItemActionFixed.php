<?php
declare(strict_types=1);

namespace App\Samples;

use App\Attributes\AuditExempt;
use App\Attributes\MustAudit;
use App\AuditLog;
use App\Item;

/** ItemAction の 3 つの違反を直した版。検査は 0 violation(s) で緑になる */
final class ItemActionFixed
{
    public function __construct(private readonly AuditLog $audit) {}

    #[MustAudit]
    public function store(array $input): Item
    {
        $item = Item::create($input);
        $this->audit->record('created', $item);
        return $item;
    }

    #[MustAudit]
    public function update(Item $item, array $input): Item
    {
        $item->update($input);
        $this->audit->record('updated', $item);     // 呼び出しを戻した
        return $item;
    }

    #[MustAudit]                                     // 宣言を足した
    public function delete(Item $item): void
    {
        $item->delete();
        $this->audit->record('deleted', $item);
    }

    #[AuditExempt('論理削除の取り消しで、削除時に記録済みの操作を戻すだけ')]   // 理由を書いた
    public function restore(Item $item): void { $item->restore(); }

    #[AuditExempt('再設定トークンの技術的な更新のみで、業務操作ではない')]
    public function rotateToken(Item $item): void { $item->rotateToken(); }
}
