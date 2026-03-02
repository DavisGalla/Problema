<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompetitionController;

Route::get('/', function () { 
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/competitions', [CompetitionController::class, 'index'])->name('competition.index');
    Route::get('/competitions/publish', [CompetitionController::class, 'create'])->name('competition.create');
    Route::post('/competitions', [CompetitionController::class, 'store'])->name('competition.store');
    Route::get('/competitions/{competition}', [CompetitionController::class, 'show'])->name('competition.show');
    Route::post('/competitions/{competition}/signup', [CompetitionController::class, 'signUp'])->name('competition.signup');
});

require __DIR__.'/auth.php';
