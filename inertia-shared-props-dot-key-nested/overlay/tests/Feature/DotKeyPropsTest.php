<?php

namespace Tests\Feature;

use Tests\TestCase;

class DotKeyPropsTest extends TestCase
{
    /** Inertia のリクエストとして取り、サーバーが返す page オブジェクトの props を印字する */
    public function test_show_props(): void
    {
        $r = $this->get('/items', ['X-Inertia' => 'true', 'Accept' => 'application/json']);
        $props = $r->json('props');
        fwrite(STDERR, "\n--- props = " . json_encode($props, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
        fwrite(STDERR, "--- props['i18n.labelOverrides'] = " . var_export($props['i18n.labelOverrides'] ?? null, true) . "\n");
        fwrite(STDERR, "--- props['i18n']['labelOverrides'] = " . json_encode($props['i18n']['labelOverrides'] ?? null, JSON_UNESCAPED_UNICODE) . "\n");
        $r->assertOk();
    }

    /** 記事の「直ったことの確かめ方」。入れ子の形を固定し、フラットなキーが無いことを見る */
    public function test_nested_shape_is_fixed(): void
    {
        $props = $this->get('/items', ['X-Inertia' => 'true'])->json('props');
        $this->assertSame(['item.title' => '件名（上書き）'], $props['i18n']['labelOverrides']);
        $this->assertArrayNotHasKey('i18n.labelOverrides', $props);
    }
}
