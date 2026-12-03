<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/**
 * 隔離した作業ツリー。fixtures/repo を一時ディレクトリに複製し、終わったら消す。
 */
final class Workspace
{
    private function __construct(public readonly string $path) {}

    public static function fromFixture(string $fixture): self
    {
        $path = sys_get_temp_dir().'/eval-'.bin2hex(random_bytes(6));
        self::copyTree($fixture, $path);

        return new self($path);
    }

    public function dispose(): void
    {
        self::removeTree($this->path);
    }

    private static function copyTree(string $from, string $to): void
    {
        if (! is_dir($from)) {
            throw new RuntimeException("複製元がありません: {$from}");
        }
        mkdir($to, 0777, true);
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($from, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::SELF_FIRST);
        foreach ($it as $item) {
            $target = $to.'/'.substr($item->getPathname(), strlen($from) + 1);
            $item->isDir() ? mkdir($target) : copy($item->getPathname(), $target);
        }
    }

    private static function removeTree(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
        rmdir($dir);
    }
}
