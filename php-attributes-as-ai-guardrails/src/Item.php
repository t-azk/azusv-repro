<?php
declare(strict_types=1);

namespace App;

/** 検査対象のサンプルが触るモデルの代わり。中身は空 */
final class Item
{
    public static function create(array $input): self { return new self(); }
    public function update(array $input): bool { return true; }
    public function delete(): void {}
    public function restore(): void {}
    public function rotateToken(): void {}
}
