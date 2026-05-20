<x-admin-layout>
    @section('page_title', 'Detail Keuangan Mitra')

    <div class="mb-6">
        <a href="{{ route('admin.keuangan') }}" class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-blue-600 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Rekap Keuangan
        </a>
    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-black text-slate-800">{{ $mitra->nama_travel ?? 'Nama PT Belum Diatur' }}</h2>
            <p class="text-sm text-slate-500 mt-1">Pemilik / PIC: <span class="font-bold text-slate-700">{{ $mitra->name }}</span></p>
            <p class="text-xs text-slate-400 mt-1">{{ $mitra->email }}</p>
        </div>
        <div class="text-right">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pendapatan Bersih</p>
            <h3 class="text-3xl font-black text-emerald-600">Rp {{ number_format($transaksi->sum('total_bayar'), 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-50 bg-slate-50/50">
            <h4 class="font-black text-slate-800 text-lg">Rincian Transaksi Lunas</h4>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-white text-slate-400 text-[10px] uppercase font-bold tracking-widest border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4">Tanggal Transaksi</th>
                    <th class="px-6 py-4">Penumpang</th>
                    <th class="px-6 py-4">Rute Perjalanan</th>
                    <th class="px-6 py-4 text-center">Kursi</th>
                    <th class="px-6 py-4 text-right">Nominal Masuk</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($transaksi as $t)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-slate-500 font-medium">{{ \Carbon\Carbon::parse($t->created_at)->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 font-bold text-slate-700">{{ $t->nama_penumpang }}</td>
                    <td class="px-6 py-4 font-bold text-slate-600">{{ $t->titik_asal }} <span class="text-slate-400 mx-1">&rarr;</span> {{ $t->titik_tujuan }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded-md text-xs font-black">{{ $t->jumlah_kursi }}</span>
                    </td>
                    <td class="px-6 py-4 text-right font-black text-slate-800">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-400 italic">Belum ada transaksi tiket lunas untuk mitra ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>