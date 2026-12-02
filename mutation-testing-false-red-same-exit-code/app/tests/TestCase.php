<?php

namespace Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;

// 測定環境の故障を作る場所。実際の環境では DB 接続だったものを、環境変数 1 つで真似る
abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (($_SERVER['DB_HOST'] ?? getenv('DB_HOST') ?: '') === '') {
            throw new \RuntimeException('Database hosts array is empty.');
        }
    }
}
