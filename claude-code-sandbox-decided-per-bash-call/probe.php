<?php
// 1 呼び出し 1 形で回す。.env の中身は出さず、読めたかとバイト数だけ出す。
$label = $argv[1] ?? 'php';
$exists = file_exists('.env') ? 'yes' : 'no';
$data = @file_get_contents('.env');
$env = $data === false ? 'denied' : 'read ' . strlen($data) . ' bytes';
$proxy = [];
foreach (['HTTP_PROXY', 'HTTPS_PROXY', 'ALL_PROXY'] as $v) {
    $val = getenv($v);
    if ($val !== false && $val !== '') {
        $proxy[] = $v;
    }
}
$lines = @file('/proc/net/route');
$routes = $lines === false ? -1 : max(0, count($lines) - 1);
printf("form=%s env_exists=%s env=%s proxy=%s routes=%d\n", $label, $exists, $env, $proxy ? implode(',', $proxy) : 'none', $routes);
