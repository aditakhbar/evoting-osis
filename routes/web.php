<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Siswa\AuthController;
use App\Http\Controllers\Siswa\VotingController;

Route::get('/', function () {
    $pemilihan = \App\Models\Pemilihan::whereIn('status', ['aktif', 'selesai'])->latest()->first();
    
    if ($pemilihan && $pemilihan->status === 'selesai') {
        return redirect()->route('siswa.hasil');
    }
    
    return redirect()->route('siswa.login');
});

Route::get('/hasil', [VotingController::class, 'hasil'])->name('siswa.hasil');

Route::get('/login', [AuthController::class, 'showLogin'])->name('siswa.login');
Route::post('/login', [AuthController::class, 'login'])->name('siswa.login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('siswa.logout');

Route::middleware(\App\Http\Middleware\SiswaAuth::class)->group(function () {
    Route::get('/voting', [VotingController::class, 'index'])->name('siswa.voting');
    Route::post('/voting', [VotingController::class, 'vote'])->name('siswa.vote');
});