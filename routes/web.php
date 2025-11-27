<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WidgetController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/widget-1', [WidgetController::class, 'firstWidget']);
Route::get('/widget-2', [WidgetController::class, 'secondWidget']);
Route::get('/widget-3', [WidgetController::class, 'thirdWidget']);
Route::get('/wise-types', [WidgetController::class, 'showTypes']);
//Route::get('/wise/test-token', [WidgetController::class, 'testToken']);




