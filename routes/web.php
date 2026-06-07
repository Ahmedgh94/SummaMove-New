<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PrestatieController;
use App\Http\Controllers\GebruikersController;
use App\Http\Controllers\OefeningenController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Session;

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'nl'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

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