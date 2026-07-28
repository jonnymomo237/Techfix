<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — TechFix Marketplace
|--------------------------------------------------------------------------
| These routes are prefixed with /api automatically.
| Future mobile app endpoints go here.
*/

Route::get('/health', fn() => response()->json(['status' => 'ok', 'app' => 'TechFix']));

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());
});
