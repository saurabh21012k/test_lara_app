<?php

use App\Http\Controllers\DSAController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/pattern/triangle/{n}', [DSAController::class, 'trianglePattern']);
