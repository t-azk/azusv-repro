<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class EmptyStringTest extends TestCase
{
    use DatabaseMigrations;

    private function send(string $mode, array $payload, int $quantity = 7): string
    {
        $item = Item::create(['name' => 'x', 'quantity' => $quantity, 'start_date' => '2026-01-01', 'memo' => 'm']);
        $res = $this->put("/items/{$item->id}/{$mode}", $payload, ["Accept" => "application/json"]);
        $status = $res->status();
        $detail = match (true) {
            $status === 200 => json_encode($res->json('validated'), JSON_UNESCAPED_SLASHES) . ' -> ' . json_encode($res->json('item'), JSON_UNESCAPED_SLASHES),
            $status === 422 => json_encode($res->json("errors"), JSON_UNESCAPED_UNICODE),
            $status === 500 => get_class($res->exception) . ': ' . preg_replace('/\s+/', ' ', $res->exception->getMessage()),
            default => '',
        };
        $line = sprintf("%-9s existing=%d payload=%-40s => %d %s", $mode, $quantity, json_encode($payload), $status, $detail);
        fwrite(STDERR, $line . "\n");
        return $line;
    }

    public function test_matrix(): void
    {
        fwrite(STDERR, "\n--- ConvertEmptyStringsToNull: " . (env('REPRO_REMOVE') ? 'REMOVED' : 'default (on)') . " ---\n");
        foreach (['plain', 'nullable', 'required'] as $mode) {
            $this->send($mode, ['quantity' => '']);
        }
        $this->send('plain', ['start_date' => '']);
        $this->send('plain', ['memo' => '']);
        $this->send('plain', ['quantity' => ''], quantity: 0);
        $this->assertTrue(true);
    }
}
