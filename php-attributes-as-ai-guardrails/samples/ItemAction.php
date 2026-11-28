<?php
declare(strict_types=1);

namespace App\Samples;

use App\Attributes\AuditExempt;
use App\Attributes\MustAudit;
use App\AuditLog;
use App\Item;

/** 検査対象のサンプル。5 つのメソッドのうち、OK となるべきものは 2 つ */
final class ItemAction
{
    public function __construct(private readonly AuditLog $audit) {}

    #[MustAudit]
    public function store(array $input): Item
    {
        $item = Item::create($input);
        $this->audit->record('created', $item);      // 宣言どおり → OK
        return $item;
    }

    #[MustAudit]
    public function update(Item $item, array $input): Item
    {
        $item->update($input);
        // $this->audit->record('updated', $item);   // コメントアウト → 違反
        return $item;
    }

    public function delete(Item $item): void          // 宣言なし → 違反
    {
        $item->delete();
    }

    #[AuditExempt('理由')]                            // 形骸的な理由 → 違反
    public function restore(Item $item): void { $item->restore(); }

    #[AuditExempt('再設定トークンの技術的な更新のみで、業務操作ではない')]   // OK
    public function rotateToken(Item $item): void { $item->rotateToken(); }
}
