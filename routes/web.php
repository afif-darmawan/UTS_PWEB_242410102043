<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| File ini SAMA PERSIS dengan contoh sebelumnya.
| Logika routing tidak perlu diubah.
|
*/

// Redirect root to login page
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes for displaying pages (GET)
Route::get('/login', [PageController::class, 'showLogin'])->name('login');
Route::get('/dashboard', [PageController::class, 'showDashboard'])->name('dashboard');
Route::get('/pengelolaan', [PageController::class, 'showPengelolaan'])->name('pengelolaan');
Route::get('/profile', [PageController::class, 'showProfile'])->name('profile');

// Route for handling login submission (POST)
Route::post('/login', [PageController::class, 'handleLogin'])->name('login.handle');

