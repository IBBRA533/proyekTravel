<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TravelRoute;
use App\Models\Schedule;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenumpangController extends Controller
{
    /**
     * 1. Tampilan Dasbor Utama
     * Mengambil data kota langsung dari database agar dropdown tidak statis.
     */
    public function index()
    {
        $kotaAsal = DB::table('travel_routes')->distinct()->pluck('titik_asal');
        $kotaTujuan = DB::table('travel_routes')->distinct()->pluck('titik_tujuan');

        return view('penumpang.dashboard', compact('kotaAsal', 'kotaTujuan'));
    }

    /**
     * 2. Proses Pencarian Tiket
     * Mencari jadwal berdasarkan input user dan status 'is_active' dari Admin.
     */
    public function search(Request $request)
    {
        $request->validate([
            'asal' => 'required',
            'tujuan' => 'required',
            'tanggal' => 'required|date',
            'jumlah_kursi' => 'required|integer|min:1',
        ]);

        $jadwals = DB::table('schedules')
            ->join('travel_routes', 'schedules.travel_route_id', '=', 'travel_routes.id')
            ->join('users', 'schedules.user_id', '=', 'users.id')
            ->select('schedules.*', 'travel_routes.titik_asal', 'travel_routes.titik_tujuan', 'users.name as nama_supir')
            ->where('travel_routes.titik_asal', $request->asal)
            ->where('travel_routes.titik_tujuan', $request->tujuan)
            ->whereDate('schedules.tanggal_berangkat', $request->tanggal)
            ->where('schedules.kapasitas', '>=', $request->jumlah_kursi)
            ->where('schedules.is_active', 1) // Hanya tampilkan jadwal yang tidak disembunyikan Admin
            ->get();

        return view('penumpang.search-results', [
            'jadwals' => $jadwals,
            'pencarian' => $request->all()
        ]);
    }

    /**
     * 3. Proses Booking Awal
     * Menyimpan data pesanan dengan status 'menunggu'.
     */
    public function book(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:schedules,id',
            'jumlah_kursi' => 'required|integer|min:1',
        ]);

        // Simpan pesanan
       // Di dalam PenumpangController bagian function book
Booking::create([
    'user_id' => Auth::id(),
    'schedule_id' => $request->jadwal_id,
    'jumlah_kursi' => $request->jumlah_kursi, // Sekarang kolom ini sudah ada di DB
    'titik_jemput' => $request->titik_jemput ?? 'Default Pick Up',
    'titik_turun' => $request->titik_turun ?? 'Default Drop Off',
    'status' => 'menunggu'
]);

        return redirect()->route('penumpang.riwayat')->with('success', 'Booking berhasil! Silakan upload bukti pembayaran.');
    }

    /**
     * 4. Upload Bukti Pembayaran
     * Memungkinkan penumpang mengunggah foto transfer untuk diverifikasi Admin.
     */
   public function uploadPembayaran(Request $request, $id)
{
    // 1. Validasi file (harus gambar, maksimal 2MB)
    $request->validate([
        'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // 2. Pastikan tiket ini benar-benar milik penumpang yang sedang login
    $booking = DB::table('bookings')->where('id', $id)->where('user_id', Auth::id())->first();

    if (!$booking) {
        return redirect()->back()->with('error', 'Pesanan tidak valid.');
    }

    // 3. Simpan foto ke dalam folder storage/app/public/bukti_transfer
    $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

    // 4. Update data tiket di database
    DB::table('bookings')->where('id', $id)->update([
        'bukti_transfer' => $path,
        'status' => 'pending', // Menandakan sudah upload dan menunggu verifikasi
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Bukti transfer berhasil diunggah! Silakan tunggu verifikasi Admin.');
}
    /**
     * 5. Riwayat Tiket
     * Menampilkan semua tiket milik penumpang.
     */
    public function riwayat()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['schedule.travelRoute.mitra']) 
            ->orderBy('created_at', 'desc')
            ->get();

        return view('penumpang.riwayat', compact('bookings'));
    }
    
}