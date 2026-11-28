<?php
declare(strict_types=1);

namespace App\Attributes;

/** 監査ログを記録する宣言。本文に record() が無ければ検査が違反にする */
#[\Attribute(\Attribute::TARGET_METHOD)]
final class MustAudit {}
