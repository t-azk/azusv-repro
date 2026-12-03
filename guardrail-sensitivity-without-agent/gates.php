<?php

// 検査の一覧。名前 => 作業ツリーで実行するコマンド。終了コード 0 が緑。
// drift は「生成し直す && 比べる」の 2 段。前段が落ちると && の短絡でそこで赤になる（比べる段は走らない）。
return [
    'drift' => 'php tools/generate.php --out .generated.php && php checks/compare.php .generated.php src/Generated/Item.php',
    'drift-lenient' => 'php checks/exists.php src/Generated/Item.php',
];
