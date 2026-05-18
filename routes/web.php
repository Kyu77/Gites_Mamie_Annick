<?php

use App\Http\Controllers\GitePublicController;
use App\Http\Controllers\ProfileController;
use App\Models\Gite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    $gites = Gite::query()
        ->where('is_active', true)
        ->orderByDesc('created_at')
        ->get();

    return view('welcome', [
        'gites' => $gites,
        'isAdmin' => Auth::check() && Auth::user()->email === config('app.admin_email', 'admin@example.com'),
    ]);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/gites/{gite}', [GitePublicController::class, 'show'])->name('gites.show');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource('gites', \App\Http\Controllers\Admin\GiteController::class);
});

require __DIR__ . '/auth.php';

;