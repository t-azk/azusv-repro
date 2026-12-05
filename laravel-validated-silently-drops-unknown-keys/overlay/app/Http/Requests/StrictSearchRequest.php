<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

// 記事の「直し方」: 本文のキーは FailOnUnknownFields、クエリ文字列のキーは after() で突き合わせる
#[FailOnUnknownFields]
class StrictSearchRequest extends FormRequest
{
    public function rules(): array
    {
        // filter.status は入れ子のルールの例（filter[status]=… で受ける）
        return ['status' => ['nullable', 'string'], 'filter.status' => ['nullable', 'string']];
    }

    public function after(): array
    {
        return [function ($validator) {
            // クエリを . 区切りに平らにし（filter[status] → filter.status）、ルールのキーをパターンとして突き合わせる。
            // Str::is は tags.* のようなワイルドカードを扱う。str_starts_with は、親（filter）だけルールに書いて中身を書いていないときに下を通すため
            $known = ['page', ...array_keys($this->rules())];
            foreach (array_keys(Arr::dot($this->query())) as $key) {
                $matched = collect($known)->contains(
                    fn ($k) => Str::is($k, $key) || str_starts_with($key, $k.'.')
                );
                if (! $matched) {
                    $validator->errors()->add($key, "The {$key} field is not a search condition.");
                }
            }
        }];
    }
}
