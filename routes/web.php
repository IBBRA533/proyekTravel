<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PenumpangController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes - TravelKu Backend
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PENGALIHAN KE FRONTEND (NEXT.JS)
// ==========================================

Route::get('/', function () {
    return redirect('http://localhost:3000');
});

Route::get('/login', function () {
    return redirect('http://localhost:3000/login');
})->name('login');

Route::get('/register', function () {
    return redirect('http://localhost:3000/register');
})->name('register');

Route::post('/api-login', function (Request $request) {
    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate(); 
        return response()->json([
            'status' => 'success', 
            'user' => Auth::user()
        ]);
    }
    return response()->json([
        'status' => 'error', 
        'message' => 'Email atau Kata Sandi salah!'
    ], 401);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]); 

// ==========================================
// 2. ROUTE YANG MEMBUTUHKAN LOGIN (AUTH)
// ==========================================

Route::middleware('auth')->group(function () {
    
    // --- Dashboard Utama (Redirect Berdasarkan Role) ---
    Route::get('/dashboard', function () {
        /** @var \App\Models\User $user */ 
        $user = Auth::user();
        
        if (!$user) return redirect()->route('login');
        if ($user->hasRole('admin')) return redirect()->route('admin.dashboard');
        if ($user->hasRole('mitra')) return redirect()->route('mitra.dashboard');
        
        return redirect()->route('penumpang.dashboard');
    })->name('dashboard');

    // --- Route Profile Umum ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================
    // KHUSUS ADMIN (Dilindungi Middleware Role Admin)
    // ==========================================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        
        // --- Kelola Travel & Mitra ---
        Route::get('/kelola-travel', [AdminController::class, 'kelolaTravel'])->name('travel.index');
        Route::post('/kelola-travel', [AdminController::class, 'storeTravel'])->name('travel.store');
        Route::delete('/kelola-travel/{id}', [AdminController::class, 'destroyTravel'])->name('travel.destroy'); // Route Putus Kemitraan
        
        Route::get('/mitra', [AdminController::class, 'mitraIndex'])->name('mitra.index');
        Route::patch('/mitra/{id}/verifikasi', [AdminController::class, 'verifikasiMitra'])->name('mitra.verifikasi');
        
        // --- Keuangan & Pencairan ---
        Route::get('/keuangan-mitra', [AdminController::class, 'laporanKeuangan'])->name('keuangan');
        Route::get('/keuangan-mitra/{id}/detail', [AdminController::class, 'detailKeuangan'])->name('keuangan.detail'); // Detail Keuangan PT
        
        Route::get('/approval-pencairan', [AdminController::class, 'pencairanDana'])->name('pencairan');
        Route::patch('/approval-pencairan/{id}', [AdminController::class, 'updateStatusPencairan'])->name('pencairan.update');
        
        // --- Verifikasi Pembayaran Penumpang ---
        Route::get('/verifikasi-pembayaran', [AdminController::class, 'verifikasiPembayaran'])->name('pembayaran');
        Route::patch('/verifikasi-pembayaran/{id}', [AdminController::class, 'updateStatusPembayaran'])->name('pembayaran.update');
        
        // --- Manajemen Master Rute ---
        Route::get('/rute', [AdminController::class, 'kelolaRute'])->name('rute.index');
        Route::post('/rute', [AdminController::class, 'storeRute'])->name('rute.store');
        Route::patch('/rute/{id}', [AdminController::class, 'updateRute'])->name('rute.update');
        Route::delete('/rute/{id}', [AdminController::class, 'destroyRute'])->name('rute.destroy');

        // --- Monitor Jadwal ---
        Route::get('/monitor-jadwal', [AdminController::class, 'monitorJadwal'])->name('monitor-jadwal');
        Route::patch('/toggle-jadwal/{id}', [AdminController::class, 'toggleJadwal'])->name('toggle-jadwal');
       // --- Master Kelas Armada (Mobil) ---
        Route::get('/armada', [AdminController::class, 'armadaIndex'])->name('armada.index');
        Route::post('/armada', [AdminController::class, 'armadaStore'])->name('armada.store');
        Route::post('/armada/{id}/toggle', [AdminController::class, 'armadaToggle'])->name('armada.toggle');
        // --- Manajemen Penumpang & Blokir ---
        Route::get('/penumpang', [AdminController::class, 'penumpangIndex'])->name('penumpang.index');
        Route::patch('/penumpang/{id}/toggle-ban', [AdminController::class, 'penumpangToggleBan'])->name('penumpang.toggle-ban');
        
    });

   // ==========================================
    // KHUSUS MITRA TRAVEL (AREA SOPIR & PENGELOLA)
    // ==========================================
   // ==========================================
    // KHUSUS MITRA TRAVEL (AREA SOPIR & PENGELOLA)
    // ==========================================
    Route::middleware(['auth'])->prefix('mitra')->name('mitra.')->group(function () {
        
        // 1. Dashboard Utama (Ringkasan & Keuangan)
        Route::get('/dashboard', [MitraController::class, 'index'])->name('dashboard');
        
        // 2. Mode Lapangan (Jadwal Aktif Sopir Hari Ini)
        Route::get('/jadwal-aktif', [MitraController::class, 'jadwalAktif'])->name('jadwal_aktif');
        
        // 3. Tombol Toggle Status (Online/Offline) -> INI YANG BARU DITAMBAHKAN
        Route::post('/toggle-status', [MitraController::class, 'toggleStatus'])->name('toggle_status');
        
        // 4. Manifes Penumpang (Daftar orang yang mau dijemput)
        Route::get('/jadwal/{id}/penumpang', [MitraController::class, 'showPassengers'])->name('passengers');
        
        // 5. Update Status Penumpang oleh Sopir (Jemput/Selesai/Batal)
        Route::patch('/booking/{id}/status', [MitraController::class, 'updateBookingStatus'])->name('booking.updateStatus');
        
        // 6. Pencairan Dana (Withdrawal)
        Route::get('/pencairan', [MitraController::class, 'pencairan'])->name('pencairan');
        Route::post('/pencairan', [MitraController::class, 'storePencairan'])->name('pencairan.store');

        // 7. Manajemen Rute & Jadwal 
        Route::post('/rute', [MitraController::class, 'storeRoute'])->name('route.store');
        Route::get('/rute/{id}/jadwal', [MitraController::class, 'manageSchedule'])->name('schedule.index');
        Route::post('/rute/{id}/jadwal', [MitraController::class, 'storeSchedule'])->name('schedule.store');
    });
    // ==========================================
    // KHUSUS PENUMPANG
    // ==========================================
    Route::prefix('penumpang')->name('penumpang.')->group(function () {
        Route::get('/dashboard', [PenumpangController::class, 'index'])->name('dashboard');
        Route::post('/search', [PenumpangController::class, 'search'])->name('search'); 
        Route::post('/book', [PenumpangController::class, 'book'])->name('book');
        Route::get('/riwayat', [PenumpangController::class, 'riwayat'])->name('riwayat');
        Route::post('/upload-pembayaran/{id}', [PenumpangController::class, 'uploadPembayaran'])->name('upload-pembayaran');
    });

});

// ==========================================
// RUTE LOGOUT KHUSUS (ANTI 419 ERROR)
// ==========================================
Route::any('/keluar-sistem', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('http://localhost:3000/login'); 
})->name('logout.aman');

// ==========================================
// 3. FILE AUTH BAWAAN
// ==========================================
require __DIR__.'/auth.php';