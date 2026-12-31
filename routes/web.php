<?php

use Illuminate\Support\Facades\Route;
require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{code}', \App\Http\Controllers\RedirectController::class)
    ->where('code', '[A-Za-z0-9_-]+');