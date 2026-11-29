<?php

declare(strict_types=1);

// 検査: features.yaml の status が todo / doing / done のどれかであること。
// 「決まりに反したら赤」になる検査で、何もしなければ緑。タスクをやったかは見ない。

$lines = file(__DIR__.'/../features.yaml', FILE_IGNORE_NEW_LINES);
$allowed = ['todo', 'doing', 'done'];
$bad = 0;

foreach ($lines as $n => $line) {
    if (preg_match('/^\s*status:\s*(\S+)/', $line, $m) && ! in_array($m[1], $allowed, true)) {
        fwrite(STDERR, sprintf("features.yaml:%d status は %s のどれか: %s\n", $n + 1, implode('/', $allowed), $m[1]));
        $bad++;
    }
}

exit($bad === 0 ? 0 : 1);
