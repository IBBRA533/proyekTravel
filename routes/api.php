<?php
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

Route::get('/available-travel', function () {
    // Mengambil jadwal yang masih memiliki kursi kosong
    return Schedule::with('travelRoute.mitra')
        ->where('kapasitas_kursi', '>', 0)
        ->orderBy('jam_berangkat', 'asc')
        ->get();
});
Route::post('/login', function (Request $request) {
    // 1. Validasi Input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 2. Cek Kredensial (Email & Password)
    if (Auth::attempt($request->only('email', 'password'))) {
        $user = Auth::user();
        
        // Jika cocok, kembalikan respon sukses
        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'user' => $user
        ], 200);
    }

    // 3. Jika salah, kembalikan pesan error
    return response()->json([
        'status' => 'error',
        'message' => 'Email atau Kata Sandi salah!'
    ], 401);
});
Route::post('/register', function (Request $request) {
    try {
        // 1. Validasi Data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 2. Simpan ke Database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. Kembalikan balasan JSON yang rapi (Bukan Redirect)
        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil!',
            'user' => $user
        ], 201);

    } catch (ValidationException $e) {
        // Jika validasi gagal (misal email sudah dipakai)
        return response()->json([
            'status' => 'error',
            'message' => 'Validasi gagal',
            'errors' => $e->errors()
        ], 422);
    }
});