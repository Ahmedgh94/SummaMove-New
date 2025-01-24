<?php

use App\Http\Controllers\PrestatieController;
use App\Http\Controllers\GebruikersController;
use App\Http\Controllers\OefeningenController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




Route::resource('gebruikers', GebruikersController::class);
Route::resource('oefeningen'  , OefeningenController::class);
Route::get('/prestaties', [PrestatieController::class, 'index'])->name('prestaties.index');

// Route::get('/gebruikers', [GebruikersController::class, 'index'])->name('gebruikers.index');

require __DIR__.'/auth.php';