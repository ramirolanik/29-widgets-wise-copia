<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/oracle', function () {
    $result = DB::connection('oracle')->select('SELECT * FROM DUAL');
    return response()->json($result);
});
