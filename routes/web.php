<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/destinace', [DestinationController::class, 'index'])->name('destinations.index');

Route::get('/registrace', [AuthController::class, 'showRegister'])->name('register');
Route::post('/registrace', [AuthController::class, 'register']);
Route::get('/prihlaseni', [AuthController::class, 'showLogin'])->name('login');
Route::post('/prihlaseni', [AuthController::class, 'login']);
Route::post('/odhlaseni', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/prehled', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/moje-cesty', [TripController::class, 'index'])->name('trips.index');
    Route::get('/cesty/nova', [TripController::class, 'create'])->name('trips.create');
    Route::post('/cesty', [TripController::class, 'store'])->name('trips.store');
    Route::patch('/cesty/{trip}/splnit', [TripController::class, 'complete'])->name('trips.complete');
    Route::delete('/cesty/{trip}', [TripController::class, 'destroy'])->name('trips.destroy');

    Route::get('/rozpocet', [BudgetController::class, 'index'])->name('budget.index');
    Route::post('/rozpocet/vklad', [BudgetController::class, 'deposit'])->name('budget.deposit');
    Route::post('/rozpocet/nastavit', [BudgetController::class, 'update'])->name('budget.update');
});
