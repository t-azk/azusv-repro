<?php

namespace Tests;

use App\Guard;

final class GuardTest extends TestCase
{
    private Guard $guard;

    protected function setUp(): void
    {
        parent::setUp();
        $this->guard = new Guard(maxFiles: 2, accept: ['pdf', 'png']);
    }

    public function test_count_over_max_is_rejected(): void
    {
        $this->assertTrue($this->guard->allowsCount(2));
        $this->assertFalse($this->guard->allowsCount(3));
    }

    public function test_extension_is_case_insensitive(): void
    {
        $this->assertTrue($this->guard->allowsName('scan.PDF'));
        $this->assertFalse($this->guard->allowsName('scan.exe'));
    }

    public function test_reject_returns_only_disallowed_names(): void
    {
        $this->assertSame(['a.exe'], $this->guard->reject(['a.exe', 'b.png']));
    }
}
