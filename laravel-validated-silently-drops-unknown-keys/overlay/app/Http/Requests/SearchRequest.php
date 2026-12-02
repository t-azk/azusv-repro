<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// 記事の「症状」: ルールに無いキー（tel）は validated() から黙って消える
class SearchRequest extends FormRequest
{
    public function rules(): array
    {
        return ['status' => ['nullable', 'string']]; // tel はここから消した
    }
}
