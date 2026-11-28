<?php
declare(strict_types=1);

namespace App;

/** 監査ログ。サンプルなので記録先は持たない */
final class AuditLog
{
    public function record(string $event, object $subject): void {}
}
