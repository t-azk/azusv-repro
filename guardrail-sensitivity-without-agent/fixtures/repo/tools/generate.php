<?php

declare(strict_types=1);

// 生成器。definition.php を読んで、生成したクラスの中身を --out のファイルに書く。
// 未対応の型があれば「生成に失敗」と書いて終了コード 2 で落ちる。
// そのエラー文には生成しようとしていたクラス名が出る（目印をクラス名にしていると、この赤が「感度あり」に見える）。

$out = ($argv[1] ?? '') === '--out' ? ($argv[2] ?? null) : null;
if ($out === null) {
    fwrite(STDERR, "使い方: php tools/generate.php --out <ファイル>\n");
    exit(2);
}

$def = require __DIR__.'/../definition.php';
$types = ['string' => 'string', 'int' => 'int'];
$props = '';

foreach ($def['fields'] as $name => $type) {
    if (! isset($types[$type])) {
        fwrite(STDERR, "生成に失敗: {$def['class']}.{$name} の型 '{$type}' は未対応です\n");
        exit(2);
    }
    $props .= "    public {$types[$type]} \${$name};\n";
}

$src = "<?php\n\n// 生成されたファイル。手で直さない（definition.php を直して生成し直す）。\n\nfinal class {$def['class']}\n{\n{$props}}\n";
file_put_contents($out, $src);
