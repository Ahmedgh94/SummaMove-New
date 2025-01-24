<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OefeningController;
use App\Http\Controllers\API\PrestatieController;
use App\Http\Controllers\API\AuthenticationController;

Route::apiResource('/oefeningen', OefeningController::class)->only(['index', 'show']);
Route::post('/login', [AuthenticationController::class, 'login']);
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('profile', function (Request $request) {
        auth()->user();
    });
    Route::delete('prestaties/delete/{id}', [PrestatieController::class, 'destroy']);
    Route::apiResource('/prestaties', PrestatieController::class);
    Route::post('/logout', [AuthenticationController::class, 'logout']);
    Route::put('/prestaties/update/{id}',[PrestatieController::class, 'update']);
    Route::post('/prestaties/store', [PrestatieController::class,'store']);


    Route::apiResource('oefeningen', OefeningController::class)->only(['store']);

});