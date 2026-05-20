<x-mitra-layout>
    @section('page_title', 'Statistik Bisnis')

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 group hover:shadow-xl hover:shadow-indigo-500/5 transition-all duration-300">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Pendapatan Bersih</p>
            <h3 class="text-2xl font-black text-slate-800 mt-1">Rp {{ number_format($pendapatan, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 group hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Jadwal Beroperasi</p>
            <h3 class="text-2xl font-black text-slate-800 mt-1">{{ $totalJadwal }} Perjalanan</h3>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 group hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Penumpang Hari Ini</p>
            <h3 class="text-2xl font-black text-slate-800 mt-1">{{ $penumpangHariIni }} Kursi</h3>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center">
            <h4 class="font-black text-slate-800 text-lg">Pesanan Tiket Terbaru</h4>
            <a href="#" class="text-xs font-bold text-indigo-600 hover:underline">Lihat Semua Pesanan</a>
        </div>
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase font-bold tracking-widest">
                <tr>
                    <th class="px-8 py-4">Nama Penumpang</th>
                    <th class="px-8 py-4">Rute & Jam</th>
                    <th class="px-8 py-4">Kursi</th>
                    <th class="px-8 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($recentOrders as $order)
                <tr class="hover:bg-slate-50/50 transition duration-200">
                    <td class="px-8 py-4 font-bold text-slate-700">{{ $order->customer }}</td>
                    <td class="px-8 py-4">
                        <div class="text-sm font-bold text-slate-600">{{ $order->titik_asal }} → {{ $order->titik_tujuan }}</div>
                        <div class="text-[10px] text-indigo-500 font-bold uppercase">{{ $order->jam_berangkat }} WIB</div>
                    </td>
                    <td class="px-8 py-4 font-black text-slate-500">{{ $order->jumlah_kursi }}</td>
                    <td class="px-8 py-4">
                        @if($order->status == 'lunas')
                            <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-[9px] font-black uppercase">Confirmed</span>
                        @else
                            <span class="bg-amber-100 text-amber-600 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter">Waiting Payment</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-mitra-layout>