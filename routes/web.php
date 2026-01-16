<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DispositionController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // ================= ADMIN =================
    Route::middleware('role:admin,superadmin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('disposisi',DispositionController::class)->only('store');
        Route::get(
            '/letter-disposisi/{id}',
            [LetterController::class, 'disposisi']
        )->name('disposisi.view');

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'store'])->name('settings.store');
    });
    // ================= USER =================
    Route::middleware('role:user')->group(function () {
        Route::get(
            'list-tugas/disposisi',
            [DispositionController::class, 'listTugas']
        )->name('list-task');
        Route::put(
            'list-tugas/{id}',
            [DispositionController::class, 'markdone']
        )->name('markdone');

        Route::get(
            'list-tugas/{id}',
            [DispositionController::class, 'detailTugas']
        )->name('list-task.detail');
    });
    // ================= ADMIN & USER =================
    Route::middleware('role:admin,user')->group(function () {

        Route::resource('letters', LetterController::class);

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});


require __DIR__ . '/auth.php';
