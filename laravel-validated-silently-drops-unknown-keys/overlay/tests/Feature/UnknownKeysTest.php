<?php

namespace Tests\Feature;

use Tests\TestCase;

class UnknownKeysTest extends TestCase
{
    /** 記事の表。結果を STDERR に出すだけで assert はしない（見るためのテスト） */
    public function test_show_results(): void
    {
        $cases = [
            ['GET',  '/items?status=active&tel=090', []],
            ['GET',  '/items?tel=090', []],
            ['POST', '/items', ['status' => 'active', 'tel' => '090']],
            ['GET',  '/items-attribute-only?status=active&tel=090', []],
            ['POST', '/items-attribute-only', ['status' => 'active', 'tel' => '090']],
            ['GET',  '/items-strict?status=active&tel=090', []],
            ['GET',  '/items-strict?status=active&page=2', []],
            ['GET',  '/items-strict?filter[status]=active', []],
            ['GET',  '/items-strict?filter[tel]=090', []],
            ['POST', '/items-strict', ['status' => 'active', 'tel' => '090']],
        ];
        fwrite(STDERR, "\n");
        foreach ($cases as [$method, $url, $body]) {
            $r = $method === 'GET' ? $this->getJson($url) : $this->postJson($url, $body);
            $sent = $body ? ' ' . json_encode($body) : '';
            fwrite(STDERR, sprintf("--- %-4s %-45s%s => %d %s\n", $method, $url, $sent, $r->status(), $r->getContent()));
        }
        $this->assertTrue(true);
    }

    /** 記事の「直ったことの確かめ方」。StrictSearchRequest の after() を外すと赤くなる */
    public function test_unknown_search_key_is_rejected(): void
    {
        $this->getJson('/items-strict?status=active&tel=090')
            ->assertStatus(422)
            ->assertJsonValidationErrors('tel');
        $this->postJson('/items-strict', ['status' => 'active', 'tel' => '090'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('tel');
        $this->getJson('/items-strict?status=active&page=2')->assertStatus(200);
        // 入れ子のルール（filter.status）がある場合。正しい条件は 200、親の下の知らないキーは 422
        $this->getJson('/items-strict?filter[status]=active')->assertStatus(200);
        $this->getJson('/items-strict?filter[tel]=090')
            ->assertStatus(422)
            ->assertJsonValidationErrors('filter.tel');
    }
}
