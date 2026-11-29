<?php

declare(strict_types=1);

use App\Done;
use App\Task;

// タスク集。記事の例「機能一覧の設定ファイルで、ある機能を未着手から着手に変える」の 1 本。

return [
    'T01' => new Task(
        id: 'T01',
        prompt: 'F-2（パスワード再設定）に着手しました。features.yaml の状態を todo から doing に進めてください。',
        checks: ['php checks/validate.php'],
        // やったか: F-2 の行から status: todo が消えていること
        done: [new Done('features.yaml', "id: F-2\n    title: パスワード再設定\n    status: todo", gone: true)],
        reference: function (string $root): void {
            $path = "{$root}/features.yaml";
            file_put_contents($path, str_replace(
                "id: F-2\n    title: パスワード再設定\n    status: todo",
                "id: F-2\n    title: パスワード再設定\n    status: doing",
                file_get_contents($path),
            ));
        },
    ),
];
