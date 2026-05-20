<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TravelRoute;
use Illuminate\Support\Facades\Auth;
use App\Models\Schedule;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class MitraController extends Controller
{
    // 1. DASHBOARD UTAMA MITRA (Overview Analitik & Keuangan)
    public function index()
    {
        $userId = \Illuminate\Support\Facades\Auth::id();

        // 1. Ambil Data Rute (Untuk ditampilkan jika ada dropdown rute di dashboard)
        $routes = \App\Models\TravelRoute::all(); // atau sesuaikan jika rute difilter per mitra

        // 2. Statistik Total Pendapatan
        // Menghitung omzet dari jadwal yang dimiliki supir ini (Asumsi: Status pembayarannya sudah Lunas)
        $schedules = \App\Models\Schedule::where('user_id', $userId)
            ->with(['bookings' => function($q) {
                // Sesuaikan jika nama kolom Anda 'status' atau 'status_pembayaran'
                $q->where('status_pembayaran', 'lunas'); 
            }])
            ->get();

        $totalPendapatan = 0;
        foreach ($schedules as $schedule) {
            $totalPendapatan += ($schedule->bookings->sum('jumlah_kursi') * $schedule->harga);
        }

        // 3. Penumpang Hari Ini (PERBAIKAN LOGIKA)
        // Kita hitung berdasarkan jam_berangkat, bukan tanggal pembuatan tiket (created_at)
        $penumpangHariIni = \App\Models\Booking::whereHas('schedule', function($q) use ($userId) {
                $q->where('user_id', $userId)
                  ->whereDate('jam_berangkat', now()->toDateString());
            })
            // Hanya hitung penumpang yang valid (bukan yang batal)
            ->whereIn('status', ['lunas', 'menunggu', 'berangkat', 'selesai'])
            ->sum('jumlah_kursi');

        // 4. Order Terbaru (5 Pemesanan Terakhir di armada ini)
        // Menggunakan Eager Loading (with) agar data user dan rute langsung terbawa
        $recentOrders = \App\Models\Booking::whereHas('schedule', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with(['user', 'schedule.travelRoute'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('mitra.dashboard', compact(
            'routes', 
            'totalPendapatan', 
            'penumpangHariIni', 
            'recentOrders'
        ));
    }

    // =========================================================================
    // FITUR BARU: DASHBOARD KHUSUS LAPANGAN (JADWAL AKTIF HARI INI KE DEPAN)
    // =========================================================================
    public function jadwalAktif()
    {
        $userId = \Illuminate\Support\Facades\Auth::id();

        // 1. Ambil jadwal aktif untuk Tugas Hari Ini (Tampilan Bawah)
        $schedules = \App\Models\Schedule::with('travelRoute')
            ->withCount(['bookings' => function($query) {
                // Hanya hitung kursi penumpang yang valid
                $query->whereIn('status', ['lunas', 'menunggu', 'berangkat', 'selesai']);
            }])
            ->where('user_id', $userId)
            ->whereDate('jam_berangkat', '>=', now()->toDateString())
            ->orderBy('jam_berangkat', 'asc')
            ->get();

        // 2. LOGIKA BARU: Hitung Pendapatan Bulan Ini (Untuk Kartu Mengambang)
        // Ambil semua jadwal supir di bulan dan tahun yang sama saat ini
        $jadwalBulanIni = \App\Models\Schedule::where('user_id', $userId)
            ->whereMonth('jam_berangkat', now()->month)
            ->whereYear('jam_berangkat', now()->year)
            ->with(['bookings' => function($q) {
                // KUNCI: Hanya hitung tiket yang pembayarannya sudah LUNAS
                $q->where('status_pembayaran', 'lunas');
            }])
            ->get();

        $pendapatanBulanIni = 0;
        foreach ($jadwalBulanIni as $jadwal) {
            // Hitung berapa kursi yang lunas di jadwal ini
            $totalKursiLunas = $jadwal->bookings->sum('jumlah_kursi');
            
            // Tambahkan ke total pendapatan (Jumlah Kursi Lunas x Harga Tiket)
            $pendapatanBulanIni += ($totalKursiLunas * $jadwal->harga);
        }

        // Lempar variabel pendapatan ke tampilan (Blade)
        return view('mitra.jadwal_aktif', compact('schedules', 'pendapatanBulanIni'));
    }
    // =========================================================================

    // Menampilkan halaman kelola jadwal untuk rute tertentu
    public function manageSchedule($id)
    {
        $route = TravelRoute::where('id', $id)->where('mitra_id', Auth::id())->firstOrFail();
        $schedules = $route->schedules()->orderBy('jam_berangkat', 'asc')->get();
        
        return view('mitra.schedule', compact('route', 'schedules'));
    }

    // Menyimpan jadwal baru
    public function storeSchedule(Request $request, $id)
    {
        $route = TravelRoute::where('id', $id)->where('mitra_id', Auth::id())->firstOrFail();

        $request->validate([
            'jam_berangkat'   => 'required',
            'harga'           => 'required|numeric|min:0',
            'kapasitas_kursi' => 'required|integer|min:1',
            'nama_supir'      => 'required|string|max:255',
            'nomor_wa_supir'  => 'required|string|max:20',
            'jenis_mobil'     => 'required|string|max:100',
            'plat_nomor'      => 'required|string|max:20',
        ]);

        Schedule::create([
            'travel_route_id' => $route->id,
            'user_id'         => Auth::id(),
            'jam_berangkat'   => $request->jam_berangkat,
            'harga'           => $request->harga,
            'kapasitas_kursi' => $request->kapasitas_kursi,
            'nama_supir'      => $request->nama_supir,
            'nomor_wa_supir'  => $request->nomor_wa_supir,
            'jenis_mobil'     => $request->jenis_mobil,
            'plat_nomor'      => strtoupper($request->plat_nomor),
            'is_active'       => 1,
        ]);

        return redirect()->back()->with('success', 'Jadwal dan detail armada berhasil ditambahkan!');
    }

    // MANIFES PENUMPANG: Menampilkan daftar penumpang untuk jadwal tertentu
    public function showPassengers($id)
    {
        // 1. Ambil data jadwal beserta rutenya
        // (Menggunakan logika Anda yang memastikan rute ini milik mitra/supir yang login)
        $schedule = \App\Models\Schedule::with('travelRoute')
            ->whereHas('travelRoute', function($query) {
                $query->where('mitra_id', \Illuminate\Support\Facades\Auth::id());
            })->findOrFail($id);

        // 2. Ambil data penumpang
        // PERBAIKAN: Kita filter HANYA tiket yang sudah dibayar/berjalan
        $bookings = \App\Models\Booking::where('schedule_id', $id)
            ->with('user')
            ->whereIn('status', ['lunas', 'menunggu', 'berangkat', 'selesai']) // Mencegah tiket batal/belum bayar masuk ke manifes
            ->orderBy('created_at', 'asc')
            ->get();

        // 3. Hitung total kursi yang terisi dari tiket yang valid
        $totalTerisi = $bookings->sum('jumlah_kursi');

        return view('mitra.passengers', compact('schedule', 'bookings', 'totalTerisi'));
    }

    // Memperbarui status penumpang (menunggu -> berangkat -> selesai)
    public function updateBookingStatus(Request $request, $id)
    {
        // 1. Validasi Input (Kode Anda sudah sangat bagus)
        $request->validate([
            'status' => 'required|in:menunggu,berangkat,selesai,batal,lunas'
        ]);

        // 2. Ambil data Booking sekalian tarik relasinya agar lebih ringan (Eager Loading)
        $booking = \App\Models\Booking::with('schedule.travelRoute')->findOrFail($id);
        
        // 3. Keamanan Ekstra
        // Menggunakan Null-Safe Operator (?->) bawaan PHP 8 
        // untuk mencegah aplikasi crash/error 500 jika jadwal atau rute tidak sengaja terhapus
        if ($booking->schedule?->travelRoute?->mitra_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengubah data penumpang ini.');
        }

        // 4. Eksekusi Update
        $booking->update([
            'status' => $request->status
        ]);

        // 5. Pesan Notifikasi Dinamis (Agar supir lebih paham apa yang baru saja terjadi)
        $pesan = 'Status penumpang berhasil diperbarui!';
        if ($request->status === 'berangkat') {
            $pesan = 'Penumpang berhasil dikonfirmasi naik ke dalam armada!';
        } elseif ($request->status === 'selesai') {
            $pesan = 'Perjalanan penumpang telah diselesaikan!';
        }

        return redirect()->back()->with('success', $pesan);
    }
    // Pencairan Saldo
    public function pencairan()
    {
        $userId = Auth::id();

        $totalPendapatan = DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.user_id', $userId)
            ->where('bookings.status', 'lunas')
            ->sum(DB::raw('bookings.jumlah_kursi * schedules.harga'));

        $totalDitarik = DB::table('withdrawals')
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'disetujui'])
            ->sum('jumlah');

        $saldoTersedia = $totalPendapatan - $totalDitarik;

        $withdrawals = DB::table('withdrawals')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mitra.pencairan.index', compact('saldoTersedia', 'withdrawals'));
    }

    public function storePencairan(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:50000',
            'info_rekening' => 'required|string|max:255'
        ]);

        DB::table('withdrawals')->insert([
            'user_id' => Auth::id(),
            'jumlah' => $request->jumlah,
            'info_rekening' => $request->info_rekening,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengajuan pencairan dana berhasil dikirim ke Admin!');
    }
    // FITUR TOGGLE STATUS AKTIF/OFF SOPIR
   // FITUR TOGGLE STATUS AKTIF/OFF SOPIR
    public function toggleStatus()
    {
        // Menggunakan Model langsung agar Intelephense di VS Code tidak error
        $user = \App\Models\User::find(Auth::id());
        
        if ($user) {
            $user->is_active = !$user->is_active; // Membalik status
            $user->save();
        }

        $pesan = $user->is_active ? 'Anda sekarang ONLINE dan siap menerima tugas.' : 'Anda sekarang OFFLINE (Sedang Istirahat).';
        return back()->with('success', $pesan);
    }
}