<?php

use App\Http\Controllers\PeriodLogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [PeriodLogController::class, 'index'])->name('dashboard');
    Route::post('/period-logs', [PeriodLogController::class, 'store'])->name('period-logs.store');
    Route::delete('/period-logs/{periodLog}', [PeriodLogController::class, 'destroy'])->name('period-logs.destroy');
    Route::post('/mood-logs', [\App\Http\Controllers\PeriodLogController::class, 'storeMood'])->name('mood-logs.store');


    // Rute Khusus Admin
    Route::get('/admin/dashboard', [PeriodLogController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::post('/admin/tips', [PeriodLogController::class, 'storeTip'])->name('admin.tips.store');
    Route::delete('/admin/tips/{id}', [PeriodLogController::class, 'destroyTip'])->name('admin.tips.destroy');
    Route::delete('/admin/users/{user}', [PeriodLogController::class, 'destroyUser'])->name('admin.users.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
