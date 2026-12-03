<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// 共有 props にドット付きのキーを置く（名前空間のつもり）
Route::get('/items', function () {
    Inertia::share('i18n.labelOverrides', ['item.title' => '件名（上書き）']);
    Inertia::share('i18n_locale', 'ja'); // 比較用: ドット無し

    return Inertia::render('Items/Index', ['items' => []]);
});
