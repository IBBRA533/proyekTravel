<x-admin-layout>
    @section('page_title', 'Dashboard Analitik')

    <div class="py-4 space-y-8">
        
        {{-- 1. KARTU STATISTIK ATAS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-md transition">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pendapatan</p>
                <h3 class="text-2xl font-black text-slate-800">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h3>
                <div class="mt-3 text-[9px] text-emerald-600 font-black tracking-widest uppercase bg-emerald-50 px-3 py-1.5 rounded-full w-fit border border-emerald-100">Dikonfirmasi Lunas</div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-md transition">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Tiket Terjual</p>
                <h3 class="text-2xl font-black text-slate-800">{{ $tiketTerjual ?? 0 }} Tiket</h3>
                <div class="mt-3 text-[9px] text-blue-600 font-black tracking-widest uppercase bg-blue-50 px-3 py-1.5 rounded-full w-fit border border-blue-100">Seluruh Rute</div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-md transition">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Mitra / Supir</p>
                <h3 class="text-2xl font-black text-slate-800">{{ $jumlahMitra ?? 0 }} Orang</h3>
                <div class="mt-3 text-[9px] text-indigo-600 font-black tracking-widest uppercase bg-indigo-50 px-3 py-1.5 rounded-full w-fit border border-indigo-100">Penyedia Jasa</div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-md transition">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Customer</p>
                <h3 class="text-2xl font-black text-slate-800">{{ $jumlahPenumpang ?? 0 }} User</h3>
                <div class="mt-3 text-[9px] text-amber-600 font-black tracking-widest uppercase bg-amber-50 px-3 py-1.5 rounded-full w-fit border border-amber-100">Terdaftar</div>
            </div>
        </div>

        {{-- 2. MONITOR SUPIR (Kini Lebar Penuh dengan Gaya Grid Card) --}}
        <div>
            <div class="flex justify-between items-end mb-4 px-2">
                <div>
                    <h4 class="font-black text-slate-800 text-lg flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        Monitor Supir Lapangan
                    </h4>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Status aktif armada secara real-time</p>
                </div>
                <span class="flex items-center gap-1.5 bg-blue-100 text-blue-700 text-[9px] font-black px-3 py-1.5 rounded-full uppercase tracking-widest">
                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-ping"></span> Live Center
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($drivers ?? [] as $driver)
                    <div class="bg-white rounded-[1.5rem] p-5 shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition group">
                        <div class="relative flex-shrink-0">
                            <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center text-slate-400 shadow-inner group-hover:bg-blue-50 group-hover:text-blue-500 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <span class="absolute bottom-0 right-0 w-3.5 h-3.5 border-2 border-white rounded-full {{ $driver->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}" title="{{ $driver->is_active ? 'Online' : 'Offline' }}"></span>
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-sm font-black text-slate-800 truncate" title="{{ $driver->name ?? $driver->nama_travel }}">{{ $driver->name ?? $driver->nama_travel }}</p>
                            <p class="text-[10px] font-black uppercase tracking-widest mt-0.5 {{ $driver->is_active ? 'text-emerald-500' : 'text-slate-400' }}">
                                {{ $driver->is_active ? 'Sedang Aktif' : 'Istirahat / Off' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-[2rem] p-8 text-center border border-slate-100 border-dashed">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Belum ada akun mitra/supir terdaftar.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- 3. AKTIVITAS TRANSAKSI TERBARU (Kini Lebar Penuh) --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden w-full">
            <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                <h4 class="font-black text-slate-800 text-lg flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Aktivitas Transaksi Terbaru
                </h4>
            </div>
            
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white text-slate-400 text-[10px] uppercase font-black tracking-[0.2em] border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-6">Nama Customer</th>
                            <th class="px-6 py-6">Rute Perjalanan</th>
                            <th class="px-6 py-6 text-center">Status Pembayaran</th>
                            <th class="px-8 py-6 text-right">Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentBookings ?? [] as $booking)
                        <tr class="hover:bg-blue-50/20 transition-colors">
                            <td class="px-8 py-5">
                                <div class="font-black text-slate-700 text-sm">{{ $booking->name ?? 'User' }}</div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="font-bold text-slate-600 text-xs flex items-center gap-2">
                                    <span class="bg-slate-100 px-2 py-1 rounded-md">{{ $booking->titik_asal }}</span>
                                    <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    <span class="bg-slate-100 px-2 py-1 rounded-md">{{ $booking->titik_tujuan }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($booking->status == 'lunas')
                                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border border-emerald-200 shadow-sm">Lunas</span>
                                @elseif($booking->status == 'menunggu' || $booking->status == 'menunggu_konfirmasi')
                                    <span class="bg-amber-100 text-amber-700 px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border border-amber-200 shadow-sm">Pending</span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm">{{ $booking->status }}</span>
                                @endif
                            </td>
                            <td class="px-8 py-5 text-right text-[10px] font-bold text-slate-400 uppercase">
                                {{ \Carbon\Carbon::parse($booking->created_at)->diffForHumans() }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-50 rounded-full mb-3 text-slate-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <p class="text-slate-400 font-bold tracking-tight">Belum ada transaksi terbaru yang masuk.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</x-admin-layout>