<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::get('/ping', function () {
//     return response()->json(['message' => 'pong']);
// });

// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/ping', function () {
//         return response()->json(['message' => 'pong']);
//     });
// });

Route::prefix('v1')->group(function () {
    // Route::get('/ping', function () {
    //     return response()->json(['message' => 'pong']);
    // });
    // Route::apiResource('post', App\Http\Controllers\PostController::class);
    Route::apiResource('posts', App\Http\Controllers\Api\V1\PostController::class);
});