<?php

namespace App;

// 変異を当てる対象。添付できるファイル数と拡張子を見る小さな防御
final class Guard
{
    public function __construct(private readonly int $maxFiles, private readonly array $accept) {}

    public function allowsCount(int $count): bool
    {
        return $count <= $this->maxFiles;
    }

    public function allowsName(string $name): bool
    {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        return in_array($ext, $this->accept, true);
    }

    public function reject(array $names): array
    {
        return array_values(array_filter($names, fn ($n) => ! $this->allowsName($n)));
    }
}
