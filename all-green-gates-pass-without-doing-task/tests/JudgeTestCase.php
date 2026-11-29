<?php

declare(strict_types=1);

namespace Tests;

use App\Task;
use App\Workspace;
use PHPUnit\Framework\TestCase;

abstract class JudgeTestCase extends TestCase
{
    protected Task $task;

    protected Workspace $ws;

    protected function setUp(): void
    {
        $tasks = require __DIR__.'/../tasks.php';
        $this->task = $tasks['T01'];
        $this->ws = Workspace::fromFixture(__DIR__.'/../fixtures/repo');
    }

    protected function tearDown(): void
    {
        $this->ws->dispose();
    }
}
