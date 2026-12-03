<?php

declare(strict_types=1);

// 比べる段。生成し直したもの（$argv[1]）と今のファイル（$argv[2]）が同じなら緑。
// 違えば赤。出力は「diff --git a/… b/…」の行から始める。この行は、この段でしか出ない。
// その後に出すのは、行の集まりとして違う行だけ（順序の違いや同じ行の重複では、見出しの行だけになる）。

[, $fresh, $current] = $argv;

$a = file($fresh, FILE_IGNORE_NEW_LINES);
$b = file($current, FILE_IGNORE_NEW_LINES);

if ($a === $b) {
    exit(0);
}

echo "diff --git a/{$current} b/{$current}\n";
foreach (array_diff($a, $b) as $line) {
    echo "-{$line}\n";
}
foreach (array_diff($b, $a) as $line) {
    echo "+{$line}\n";
}
exit(1);
