<?php

use App\Http\Requests\AttributeOnlySearchRequest;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\StrictSearchRequest;
use Illuminate\Support\Facades\Route;

// 検索そのものは再現に要らないので、validated() の中身を返すだけにしている
Route::match(['get', 'post'], '/items', fn (SearchRequest $request) => response()->json(['validated' => $request->validated()]));
Route::match(['get', 'post'], '/items-attribute-only', fn (AttributeOnlySearchRequest $request) => response()->json(['validated' => $request->validated()]));
Route::match(['get', 'post'], '/items-strict', fn (StrictSearchRequest $request) => response()->json(['validated' => $request->validated()]));
