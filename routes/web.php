<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Public\ActivityController as PublicActivityController;
use App\Http\Controllers\Public\FinanceController as PublicFinanceController;
use App\Http\Controllers\Public\FridayImamController as PublicFridayImamController;
use App\Http\Controllers\Public\PrayerScheduleController as PublicPrayerScheduleController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/activities', [PublicActivityController::class, 'index'])->name('activities.index');
Route::get('/finances', [PublicFinanceController::class, 'index'])->name('finances.index');
Route::get('/friday-imams', [PublicFridayImamController::class, 'index'])->name('friday-imams.index');
Route::get('/prayer-schedule', [PublicPrayerScheduleController::class, 'index'])->name('prayer-schedule.index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\FridayImamController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('activities', ActivityController::class);
    Route::resource('finances', FinanceController::class);
    Route::resource('friday_imams', FridayImamController::class);
});
