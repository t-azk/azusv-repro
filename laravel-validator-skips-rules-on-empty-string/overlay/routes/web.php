<?php

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 更新。ルールは URL で切り替える（再現用）
Route::put('/items/{item}/{mode}', function (Request $request, Item $item, string $mode) {
    $rules = match ($mode) {
        'plain'    => ['quantity' => ['integer'],             'start_date' => ['date'],             'memo' => ['string']],
        'nullable' => ['quantity' => ['nullable', 'integer'], 'start_date' => ['nullable', 'date'], 'memo' => ['nullable', 'string']],
        'required' => ['quantity' => ['required', 'integer'], 'start_date' => ['date'],             'memo' => ['string']],
    };
    $validated = $request->validate($rules);
    $item->update($validated);

    return response()->json(['validated' => $validated, 'item' => $item->fresh()->only('quantity', 'start_date', 'memo')]);
});
