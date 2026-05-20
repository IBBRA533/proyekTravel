<x-admin-layout>
    @section('page_title', 'Verifikasi Pembayaran')

    <div class="flex justify-between items-center mb-8">
        <div>
            <h3 class="text-xl font-bold text-slate-800">Menunggu Verifikasi</h3>
            <p class="text-sm text-slate-500">Cek bukti transfer dan konfirmasi pembayaran penumpang.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl mb-6 font-bold text-sm animate-fade-in-up">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-[10px] uppercase font-bold tracking-widest border-b border-slate-100">
                <tr>
                    <th class="px-6 py-5">Detail Penumpang</th>
                    <th class="px-6 py-5">Rute & Kursi</th>
                    <th class="px-6 py-5 text-right">Total Tagihan</th>
                    <th class="px-6 py-5 text-center">Bukti Transfer</th>
                    <th class="px-6 py-5 text-center">Aksi (Verifikasi)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($pendingBookings as $booking)
                <tr class="hover:bg-slate-50/80 transition duration-200">
                    <td class="px-6 py-5">
                        <div class="font-black text-slate-800 text-sm">{{ $booking->nama_penumpang }}</div>
                        <div class="text-[10px] text-slate-400 font-bold mt-1">{{ \Carbon\Carbon::parse($booking->created_at)->diffForHumans() }}</div>
                    </td>
                    <td class="px-6 py-5">
                        <div class="text-sm font-bold text-slate-600">{{ $booking->titik_asal }} → {{ $booking->titik_tujuan }}</div>
                        <span class="bg-indigo-50 text-indigo-600 px-2 py-1 rounded-lg text-[10px] font-black inline-block mt-1">{{ $booking->jumlah_kursi }} Kursi</span>
                    </td>
                    <td class="px-6 py-5 text-right font-black text-slate-800">
                        Rp {{ number_format($booking->jumlah_kursi * $booking->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-5 text-center">
                        @if($booking->bukti_transfer)
                            <a href="{{ asset('storage/' . $booking->bukti_transfer) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-bold text-xs flex items-center justify-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Lihat Bukti
                            </a>
                        @else
                            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full">Belum Upload</span>
                        @endif
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex justify-center gap-2">
                            <form action="{{ route('admin.pembayaran.update', $booking->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="lunas">
                                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white p-2 rounded-xl shadow-lg shadow-emerald-200 transition tooltip" title="Konfirmasi Lunas">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.pembayaran.update', $booking->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white p-2 rounded-xl shadow-lg shadow-rose-200 transition" title="Tolak Pembayaran" onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center text-slate-400">
                            <svg class="w-12 h-12 mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="font-bold text-sm">Hore! Semua pembayaran sudah diverifikasi.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>