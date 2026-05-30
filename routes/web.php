<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminRoomController;
use App\Http\Controllers\RoomController;    
use App\Http\Controllers\UserBookingController;

// 🔴 BARU: Rute halaman utama otomatis dilempar ke halaman login jika belum masuk
Route::get('/', function () {
    return redirect()->route('login');
})->middleware('guest');

// Kelompok Rute yang WAJIB Login (Auth Middleware)
Route::middleware(['auth'])->group(function () {
    
    // 🟢 PINDAH KE SINI: Sekarang halaman etalase & detail kamar wajib login dulu
    Route::get('/home', [RoomController::class, 'index'])->name('home');
    Route::get('/room/{id}', [RoomController::class, 'show'])->name('room.show');

    // Rute Profil User (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute Dashboard Management Hotel (Sisi Admin)
    Route::get('/admin/dashboard', [AdminRoomController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/room', [AdminRoomController::class, 'store'])->name('admin.room.store');
    Route::delete('/admin/room/{id}', [AdminRoomController::class, 'destroy'])->name('admin.room.destroy');
    Route::get('/admin/room/{id}/edit', [AdminRoomController::class, 'edit'])->name('admin.room.edit');
    Route::put('/admin/room/{id}', [AdminRoomController::class, 'update'])->name('admin.room.update');

    // Rute Proses Pemesanan & Pembayaran (Sisi Tamu)
    Route::post('/room/{id}/checkout', [UserBookingController::class, 'checkout'])->name('booking.checkout');
    Route::post('/booking/{id}/pay', [UserBookingController::class, 'pay'])->name('booking.pay');
    Route::delete('/admin/booking/{id}', [AdminRoomController::class, 'destroyBooking'])->name('admin.booking.destroy');
});

require __DIR__.'/auth.php';