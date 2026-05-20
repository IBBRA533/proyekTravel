<x-admin-layout>
    @section('page_title', 'Keuangan Perusahaan Travel')

    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-blue-200 mb-8 flex justify-between items-center group overflow-hidden relative">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
        <div class="relative z-10">
            <p class="text-blue-100 font-bold uppercase tracking-widest text-xs mb-1">Total Perputaran Uang Sistem</p>
            <h2 class="text-4xl font-black tracking-tighter">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h2>
        </div>
        <div class="relative z-10 hidden md:block">
            <button class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-6 py-3 rounded-xl font-bold text-sm transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Laporan PDF
            </button>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
            <div>
                <h4 class="font-black text-slate-800 text-lg">Rincian Pendapatan per Mitra</h4>
                <p class="text-xs text-slate-500 font-medium mt-1">Data dihitung berdasarkan tiket dengan status lunas.</p>
            </div>
        </div>
        <table class="w-full text-left">
            <thead class="bg-white text-slate-400 text-[10px] uppercase font-bold tracking-widest border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5">Perusahaan Travel</th>
                    <th class="px-8 py-5 text-center">Tiket Terjual</th>
                    <th class="px-8 py-5 text-right">Total Pendapatan (Rp)</th>
                    <th class="px-8 py-5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($laporanKeuangan as $laporan)
                <tr class="hover:bg-slate-50/80 transition duration-200">
                    <td class="px-8 py-5">
                        <div class="font-black text-slate-700 text-sm">{{ $laporan->nama_travel ?? 'Nama PT Belum Diisi' }}</div>
                        <div class="text-xs text-slate-400 mt-0.5">PIC: <span class="font-bold">{{ $laporan->pic_name }}</span></div>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <span class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-xl text-xs font-black">{{ $laporan->tiket_terjual }} Kursi</span>
                    </td>
                    <td class="px-8 py-5 text-right font-black text-slate-800">
                        Rp {{ number_format($laporan->total_pendapatan, 0, ',', '.') }}
                    </td>
                    <td class="px-8 py-5 text-center">
                        <a href="{{ route('admin.keuangan.detail', $laporan->id) }}" class="inline-block text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-xl text-xs font-bold transition">
    Lihat Detail
</a>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-8 py-10 text-center text-slate-400 italic text-sm">Belum ada data keuangan mitra.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>