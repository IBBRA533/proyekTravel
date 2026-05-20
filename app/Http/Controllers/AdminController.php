<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ArmadaClass;

class AdminController extends Controller
{
    // Menampilkan halaman dashboard utama untuk Admin
    public function index()
    {
        // 1. Total Pendapatan: Menghitung (jumlah_kursi * harga) dari booking yang lunas
        $totalPendapatan = DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('bookings.status', 'lunas')
            ->sum(DB::raw('bookings.jumlah_kursi * schedules.harga'));

        // 2. Data User (Mitra & Penumpang)
        $jumlahMitra = DB::table('model_has_roles')->where('role_id', 2)->count(); 
        $jumlahPenumpang = DB::table('model_has_roles')->where('role_id', 3)->count();

        // 3. Total Tiket Terjual
        $tiketTerjual = DB::table('bookings')->where('status', 'lunas')->sum('jumlah_kursi');

        // 4. Aktivitas Terbaru
        $recentBookings = DB::table('bookings')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('travel_routes', 'schedules.travel_route_id', '=', 'travel_routes.id')
            ->select('bookings.*', 'users.name', 'travel_routes.titik_asal', 'travel_routes.titik_tujuan')
            ->orderBy('bookings.created_at', 'desc')
            ->limit(5)
            ->get();

        // =========================================================================
        // Mengambil data mitra/supir untuk panel Live Monitor di Dashboard
        // =========================================================================
        $drivers = User::role('supir')->get();

        return view('admin.dashboard', compact(
            'totalPendapatan', 'jumlahMitra', 'jumlahPenumpang', 'tiketTerjual', 'recentBookings', 'drivers'
        ));
    }

    public function mitraIndex()
    {
        // Ambil user yang rolenya 'mitra'
        $mitras = User::role('mitra')->get(); 
        return view('admin.mitra.index', compact('mitras'));
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        
        // Logika sederhana: kita bisa gunakan kolom 'is_active' atau custom field lainnya
        // Disini kita contohkan mengubah status aktif
        $user->update(['email_verified_at' => now()]); // Contoh verifikasi simpel

        return redirect()->back()->with('success', 'Mitra ' . $user->name . ' telah diverifikasi!');
    }

    public function monitorJadwal()
    {
        // 1. Ambil data jadwal beserta info Rute dan PT Travel yang bertanggung jawab
        $schedules = DB::table('schedules')
            ->join('travel_routes', 'schedules.travel_route_id', '=', 'travel_routes.id')
            ->join('users', 'schedules.user_id', '=', 'users.id') // User di sini adalah Mitra/PT Travel
            ->select(
                'schedules.*', 
                'travel_routes.titik_asal', 
                'travel_routes.titik_tujuan', 
                'users.name as nama_pt_travel'
            )
            // Gunakan created_at jika kolom tanggal_berangkat belum ada di DB Anda
            ->orderBy('schedules.created_at', 'desc') 
            ->get();

        // 2. Loop untuk mengambil rincian penumpang (Manifest) di setiap jadwal
        foreach ($schedules as $sch) {
            $sch->penumpang = DB::table('bookings')
                ->join('users', 'bookings.user_id', '=', 'users.id')
                ->where('bookings.schedule_id', $sch->id)
                ->select(
                    'bookings.*', 
                    'users.name as nama_penumpang', 
                    // KEMBALIKAN KE NOMOR WA ASLI
                    'users.nomor_wa as wa_penumpang' 
                )
                ->get();
        }

        return view('admin.schedules.monitor', compact('schedules'));
    }

    public function toggleJadwal($id)
    {
        $schedule = DB::table('schedules')->where('id', $id)->first();
        
        // Balikkan statusnya (jika 1 jadi 0, jika 0 jadi 1)
        DB::table('schedules')->where('id', $id)->update([
            'is_active' => !$schedule->is_active,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Status jadwal berhasil diubah!');
    }

  public function kelolaTravel()
    {
        // Ambil semua user yang murni memiliki role 'supir'
        $travels = \App\Models\User::whereHas('roles', function($q) {
            $q->where('name', 'supir');
        })->get();

        return view('admin.travel.index', compact('travels'));
    }

    public function laporanKeuangan()
    {
        // Mengambil data semua user yang memiliki role 'mitra'
        // Lalu di-JOIN dengan jadwal dan booking mereka untuk menghitung total uang
        $laporanKeuangan = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->leftJoin('schedules', 'users.id', '=', 'schedules.user_id')
            ->leftJoin('bookings', function($join) {
                $join->on('schedules.id', '=', 'bookings.schedule_id')
                     ->where('bookings.status', '=', 'lunas'); // Hanya hitung yang lunas
            })
            ->where('roles.name', 'mitra')
            ->select(
                'users.id',
                'users.nama_travel',
                'users.name as pic_name',
                DB::raw('COALESCE(SUM(bookings.jumlah_kursi * schedules.harga), 0) as total_pendapatan'),
                DB::raw('COALESCE(SUM(bookings.jumlah_kursi), 0) as tiket_terjual')
            )
            ->groupBy('users.id', 'users.nama_travel', 'users.name')
            ->orderByDesc('total_pendapatan') // Urutkan dari yang pendapatannya paling besar
            ->get();

        // Hitung grand total (keseluruhan uang yang berputar di aplikasi)
        $grandTotal = $laporanKeuangan->sum('total_pendapatan');

        return view('admin.keuangan.index', compact('laporanKeuangan', 'grandTotal'));
    }

  public function storeTravel(Request $request)
    {
        // 1. Validasi Inputan
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'nomor_wa'      => 'required|string|max:20',
            'nama_travel'   => 'required|string|max:255',
            'alamat_travel' => 'required|string',
        ]);

        // 2. Simpan Data ke Database (Tabel Users)
        $user = \App\Models\User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => \Illuminate\Support\Facades\Hash::make($request->password),
            'nomor_wa'      => $request->nomor_wa,
            'nama_travel'   => $request->nama_travel,
            'alamat_travel' => $request->alamat_travel,
            'is_active'     => 1, // Set default aktif
        ]);

        // 3. PASTIKAN ROLE ADA DI DATABASE (Pencegah Error Spatie)
        // Baris ini memastikan sistem memiliki role 'mitra' dan 'supir'. 
        // Jika belum ada, sistem akan otomatis membuatnya detik ini juga.
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'mitra', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'supir', 'guard_name' => 'web']);

        // 4. PAKSA GANTI ROLE (Solusi Utama)
        // Memberikan 2 kunci sekaligus ('mitra' dan 'supir') agar akun ini 
        // tidak diblokir oleh Middleware lama, sekaligus menghapus role 'penumpang' bawaan.
        $user->syncRoles(['mitra', 'supir']);

        return redirect()->back()->with('success', 'Akun Supir Baru Berhasil Didaftarkan!');
    }
    // Menampilkan daftar pesanan yang butuh verifikasi
    public function verifikasiPembayaran()
    {
        // Ambil semua booking yang statusnya BUKAN 'lunas' (misal: 'menunggu', 'pending')
        $pendingBookings = DB::table('bookings')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('travel_routes', 'schedules.travel_route_id', '=', 'travel_routes.id')
            ->select(
                'bookings.id',
                'users.name as nama_penumpang',
                'travel_routes.titik_asal',
                'travel_routes.titik_tujuan',
                'bookings.jumlah_kursi',
                'schedules.harga',
                'bookings.bukti_transfer',
                'bookings.status',
                'bookings.created_at'
            )
            ->where('bookings.status', '!=', 'lunas')
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        return view('admin.pembayaran.index', compact('pendingBookings'));
    }

    // Fungsi untuk mengubah status menjadi Lunas atau Ditolak
    public function updateStatusPembayaran(Request $request, $id)
    {
        DB::table('bookings')->where('id', $id)->update([
            'status' => $request->status // Akan diisi 'lunas' atau 'ditolak' dari tombol
        ]);

        return redirect()->back()->with('success', 'Status pembayaran tiket berhasil diperbarui!');
    }

    public function pencairanDana()
    {
        $withdrawals = DB::table('withdrawals')
            ->join('users', 'withdrawals.user_id', '=', 'users.id')
            ->select('withdrawals.*', 'users.nama_travel', 'users.name as pic_name')
            ->orderBy('withdrawals.created_at', 'desc')
            ->get();

        return view('admin.pencairan.index', compact('withdrawals'));
    }

    public function updateStatusPencairan(Request $request, $id)
    {
        DB::table('withdrawals')->where('id', $id)->update([
            'status' => $request->status, // 'disetujui' atau 'ditolak'
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Status pencairan dana PT Travel berhasil diupdate!');
    }

    // Menampilkan daftar rute resmi
    public function kelolaRute()
    {
        $rute = DB::table('travel_routes')
            ->orderBy('titik_asal')
            ->orderBy('titik_tujuan')
            ->get();

        return view('admin.rute.index', compact('rute'));
    }

    // Menambah rute baru ke database
    public function storeRute(Request $request)
    {
        $request->validate([
            'titik_asal' => 'required|string|max:255',
            'titik_tujuan' => 'required|string|max:255',
        ]);

        // Cek agar tidak ada rute ganda (misal Medan-Siantar sudah ada)
        $exists = DB::table('travel_routes')
            ->where('titik_asal', $request->titik_asal)
            ->where('titik_tujuan', $request->titik_tujuan)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Rute ini sudah ada di database!');
        }

        DB::table('travel_routes')->insert([
            'titik_asal' => strtoupper($request->titik_asal), // Jadikan huruf besar agar seragam
            'titik_tujuan' => strtoupper($request->titik_tujuan),
            'mitra_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Rute baru berhasil ditambahkan!');
    }

    public function detailKeuangan($id)
    {
        // 1. Ambil data Mitra/PT Travel tersebut
        $mitra = DB::table('users')->where('id', $id)->first();

        // 2. Ambil semua tiket berstatus "lunas" milik jadwal PT tersebut
        $transaksi = DB::table('bookings')
            ->join('users', 'bookings.user_id', '=', 'users.id') // Data Penumpang
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('travel_routes', 'schedules.travel_route_id', '=', 'travel_routes.id')
            ->where('schedules.user_id', $id)
            ->where('bookings.status', 'lunas')
            ->select(
                'bookings.created_at',
                'users.name as nama_penumpang',
                'travel_routes.titik_asal',
                'travel_routes.titik_tujuan',
                'bookings.jumlah_kursi',
                'schedules.harga',
                DB::raw('bookings.jumlah_kursi * schedules.harga as total_bayar')
            )
            ->orderBy('bookings.created_at', 'desc')
            ->get();

        return view('admin.keuangan.detail', compact('mitra', 'transaksi'));
    }

    // Menampilkan form edit (opsional jika ingin pakai modal, tapi ini logic dasarnya)
    public function updateRute(Request $request, $id)
    {
        $request->validate([
            'titik_asal' => 'required|string|max:255',
            'titik_tujuan' => 'required|string|max:255',
        ]);

        DB::table('travel_routes')->where('id', $id)->update([
            'titik_asal' => strtoupper($request->titik_asal),
            'titik_tujuan' => strtoupper($request->titik_tujuan),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Rute berhasil diperbarui!');
    }

    public function destroyRute($id)
    {
        // Cek apakah rute sedang digunakan di jadwal (schedules)
        $isUsed = DB::table('schedules')->where('travel_route_id', $id)->exists();

        if ($isUsed) {
            return redirect()->back()->with('error', 'Rute tidak bisa dihapus karena sedang digunakan oleh jadwal PT Travel!');
        }

        DB::table('travel_routes')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Rute berhasil dihapus!');
    }

    public function destroyTravel($id)
    {
        // 1. Cari user mitra
        $mitra = \App\Models\User::findOrFail($id);

        // 2. Cek apakah mitra ini masih punya jadwal (schedules) aktif
        $hasSchedules = DB::table('schedules')->where('user_id', $id)->exists();

        if ($hasSchedules) {
            return redirect()->back()->with('error', 'Tidak bisa memutuskan kemitraan! PT Travel ini masih memiliki jadwal perjalanan di sistem.');
        }

        // 3. Hapus Mitra (Data login & profil)
        $mitra->delete();

        return redirect()->back()->with('success', 'Kemitraan berhasil diputuskan. Akun PT Travel telah dihapus.');
    }

    public function armadaIndex()
    {
        $armadas = ArmadaClass::orderBy('created_at', 'desc')->get();
        return view('admin.armada.index', compact('armadas'));
    }

    public function armadaStore(Request $request)
    {
        $request->validate([
            'nama_armada'        => 'required|string|max:255',
            'kapasitas_maksimal' => 'required|integer|min:1',
        ]);

        ArmadaClass::create([
            'nama_armada'        => $request->nama_armada,
            'kapasitas_maksimal' => $request->kapasitas_maksimal,
            'is_active'          => 1,
        ]);

        return redirect()->back()->with('success', 'Tipe mobil baru berhasil ditambahkan!');
    }

    public function armadaToggle($id)
    {
        $armada = ArmadaClass::findOrFail($id);
        $armada->update([
            'is_active' => !$armada->is_active
        ]);

        return redirect()->back()->with('success', 'Status operasional armada berhasil diubah!');
    }

    public function penumpangIndex()
    {
        // Mengambil user dengan role 'penumpang'
        $penumpangs = \App\Models\User::role('penumpang')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.penumpang.index', compact('penumpangs'));
    }

    public function penumpangToggleBan($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->update([
            'is_banned' => !$user->is_banned
        ]);

        $status = $user->is_banned ? 'diblokir' : 'diaktifkan kembali';
        return redirect()->back()->with('success', "Akun penumpang {$user->name} berhasil {$status}!");
    }
}