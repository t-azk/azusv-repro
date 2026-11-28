<?php
declare(strict_types=1);

namespace App\Samples;

/** 検査対象のメソッドが 1 つも無いファイル。検査は「0 violation(s)」で緑になるが、何も検査していない */
final class NoTarget
{
    public function __construct() {}
}
