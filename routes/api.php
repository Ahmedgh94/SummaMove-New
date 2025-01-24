<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OefeningController;
use App\Http\Controllers\API\PrestatieController;
use App\Http\Controllers\API\AuthenticationController;

// Definieer routes voor de 'oefeningen' resource (alleen index en show methodes)
Route::apiResource('/oefeningen', OefeningController::class)->only(['index', 'show']);

// Login route
Route::post('/login', [AuthenticationController::class, 'login']);

// Beveiligde routes met middleware 'auth:sanctum'
Route::group(['middleware' => ['auth:sanctum']], function () {

    // Route voor het ophalen van profielinformatie van de ingelogde gebruiker
    Route::get('profile', function (Request $request) {
        auth()->user(); // Retourneer de ingelogde gebruiker
    });

    // Route voor het verwijderen van een prestatie
    Route::delete('prestaties/delete/{id}', [PrestatieController::class, 'destroy']);

    // Definieer alle methodes voor de 'prestaties' resource (index, show, store, update, destroy)
    Route::apiResource('/prestaties', PrestatieController::class);

    // Logout route
    Route::post('/logout', [AuthenticationController::class, 'logout']);

    // Route voor het updaten van een specifieke prestatie
    Route::put('/prestaties/update/{id}',[PrestatieController::class, 'update']);

    // Route voor het opslaan van een nieuwe prestatie
    Route::post('/prestaties/store', [PrestatieController::class,'store']);

    // Route voor het toevoegen van nieuwe 'oefeningen'
    Route::apiResource('oefeningen', OefeningController::class)->only(['store']);
}); 
