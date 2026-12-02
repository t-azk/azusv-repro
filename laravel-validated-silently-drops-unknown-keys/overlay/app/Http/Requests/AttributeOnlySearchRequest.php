<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;

// 記事の :::message: FailOnUnknownFields だけだとクエリ文字列は 200 のまま
#[FailOnUnknownFields]
class AttributeOnlySearchRequest extends FormRequest
{
    public function rules(): array
    {
        return ['status' => ['nullable', 'string']];
    }
}
