<?php

declare(strict_types=1);

// 鈍い検査の例。生成されたファイルが「あるか」しか見ないので、手で直されても緑のまま。

exit(is_file($argv[1]) ? 0 : 1);
