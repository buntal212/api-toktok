<?php

use App\Http\Controllers\Api\TikTokAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('tiktok')->group(function () {

    Route::get('/authorize', [
        TikTokAuthController::class,
        'authorize'
    ]);

    Route::get('/callback', [
        TikTokAuthController::class,
        'callback'
    ]);

});
