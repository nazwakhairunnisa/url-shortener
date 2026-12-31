<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\LinkController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

if (app()->environment('local', 'testing')) {
    Route::apiResource('links', LinkController::class)
        ->except('index')
        ->scoped(['link' => 'code']);
}