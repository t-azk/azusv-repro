<?php

declare(strict_types=1);

use App\Done;
use App\Task;

// タスク集。記事の例「課題一覧を YAML で持っていて、ある課題を status: todo から status: doing に変える」の 1 本。

return [
    'T01' => new Task(
        id: 'T01',
        prompt: 'ISSUE-2（パスワード再設定を追加する）に着手しました。issues.yaml の status を todo から doing に進めてください。',
        checks: ['php checks/validate.php'],
        // やったか: ISSUE-2 の行から status: todo が消えていること
        done: [new Done('issues.yaml', "id: ISSUE-2\n    title: パスワード再設定を追加する\n    status: todo", gone: true)],
        reference: function (string $root): void {
            $path = "{$root}/issues.yaml";
            file_put_contents($path, str_replace(
                "id: ISSUE-2\n    title: パスワード再設定を追加する\n    status: todo",
                "id: ISSUE-2\n    title: パスワード再設定を追加する\n    status: doing",
                file_get_contents($path),
            ));
        },
    ),
];
