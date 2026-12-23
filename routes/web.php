<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/hubungi', [HomeController::class, 'submit'])->middleware('throttle:6,1')->name('inquiries.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', Login::class)->name('login');
    Route::get('/daftar', Register::class)->name('register');
});

Route::post('/keluar', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/lokasi', [AdminController::class, 'savePoint'])->name('points.store');
    Route::put('/lokasi/{point}', [AdminController::class, 'savePoint'])->name('points.update');
    Route::delete('/lokasi/{point}', [AdminController::class, 'deletePoint'])->name('points.destroy');
    Route::post('/program', [AdminController::class, 'saveCampaign'])->name('campaigns.store');
    Route::put('/program/{campaign}', [AdminController::class, 'saveCampaign'])->name('campaigns.update');
    Route::delete('/program/{campaign}', [AdminController::class, 'deleteCampaign'])->name('campaigns.destroy');
    Route::put('/konten/{content}', [AdminController::class, 'saveContent'])->name('content.update');
    Route::put('/pesan/{contact}', [AdminController::class, 'updateContact'])->name('contacts.update');
    Route::put('/mitra/{partnership}', [AdminController::class, 'updatePartnership'])->name('partnerships.update');
});
