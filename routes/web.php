<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'anggota') {
        return redirect()->route('anggota.dashboard');
    }

    // fallback jika role tidak dikenal
    return redirect()->route('login');
});
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::resource('buku', BukuController::class)
            ->parameters(['buku' => 'buku']);
        Route::resource('anggota', AnggotaController::class)
            ->parameters(['anggota' => 'anggota']);
        Route::resource('peminjaman', PeminjamanController::class);
        Route::put('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
            ->name('peminjaman.kembalikan');
        Route::get('/pengembalian', [PengembalianController::class, 'index'])
            ->name('pengembalian.index');
    });
Route::prefix('anggota')
    ->middleware(['auth', 'role:anggota'])
    ->name('anggota.')
    ->group(function () {
        Route::get('/dashboard', [AnggotaController::class, 'dashboard'])->name('dashboard');
        Route::get('/buku', [BukuController::class, 'index'])->name('buku');
        Route::get('/peminjaman', [PeminjamanController::class, 'anggotaPeminjaman'])->name('peminjaman');
    });
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'anggota') {
        return redirect()->route('anggota.dashboard');
    }

    return redirect()->route('login');
})->middleware('auth')->name('dashboard');
