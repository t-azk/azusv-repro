<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;

// 記事の「直し方」: 本文のキーは FailOnUnknownFields、クエリ文字列のキーは after() で突き合わせる
#[FailOnUnknownFields]
class StrictSearchRequest extends FormRequest
{
    public function rules(): array
    {
        return ['status' => ['nullable', 'string']];
    }

    public function after(): array
    {
        return [function ($validator) {
            $known = [...array_keys($this->rules()), 'page'];
            foreach (array_diff(array_keys($this->query()), $known) as $key) {
                $validator->errors()->add($key, "The {$key} field is not a search condition.");
            }
        }];
    }
}
