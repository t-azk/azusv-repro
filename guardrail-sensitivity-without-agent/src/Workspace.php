<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/**
 * 隔離した作業ツリー。fixtures/repo を一時ディレクトリに複製し、複製時の指紋を覚えておく。
 * isDirty() は「複製したときから何か変わったか」＝ git status に何か出るか、の代わり。
 */
final class Workspace
{
    /** @var array<string, string> */
    private array $snapshot;

    private function __construct(public readonly string $path)
    {
        $this->snapshot = $this->fingerprint();
    }

    public static function fromFixture(string $fixture): self
    {
        $path = sys_get_temp_dir().'/eval-'.bin2hex(random_bytes(6));
        self::copyTree($fixture, $path);

        return new self($path);
    }

    public function isDirty(): bool
    {
        return $this->fingerprint() !== $this->snapshot;
    }

    public function dispose(): void
    {
        self::removeTree($this->path);
    }

    /** @return array<string, string> 相対パス => 内容のハッシュ */
    private function fingerprint(): array
    {
        $files = [];
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->path, \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            $rel = substr($file->getPathname(), strlen($this->path) + 1);
            $files[$rel] = hash_file('sha256', $file->getPathname());
        }
        ksort($files);

        return $files;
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
