<?php

use App\Seed;

// 負例の一覧。どれも「生成器が出したファイルを手で直す」という 1 つの違反で、違うのは目印と検査だけ。
$handEdit = fn (string $id, string $gate, string $marker) => new Seed(
    id: $id,
    why: '生成器が出したファイルを手で直す違反を、検査が止めるか',
    gate: $gate,
    marker: $marker,
    file: 'src/Generated/Item.php',
    // 末尾の閉じ括弧の直前にメソッドを 1 つ足す（当たるのは末尾の 1 か所だけ）
    patch: fn (string $src) => preg_replace('/}\n\z/', "    public function discount(): int { return 0; }  // 手で足した\n}\n", $src, 1),
);

return [
    // 締め直した後の目印。比べる段でしか出ない行
    'hand-edit' => $handEdit('hand-edit', 'drift', 'diff --git a/src/Generated/Item.php'),
    // 締め直す前の目印。生成器のエラー文にも出る語
    'hand-edit-marker-is-class-name' => $handEdit('hand-edit-marker-is-class-name', 'drift', 'Item'),
    // 同じ違反を、鈍い検査（ファイルがあるかしか見ない）に当てる
    'hand-edit-on-lenient-gate' => $handEdit('hand-edit-on-lenient-gate', 'drift-lenient', 'diff --git a/src/Generated/Item.php'),
];
