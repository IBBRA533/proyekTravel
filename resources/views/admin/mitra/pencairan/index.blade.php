<x-mitra-layout>
    @section('page_title', 'Pencairan Dana (Withdrawal)')

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
        <div class="col-span-1 md:col-span-2 bg-gradient-to-r from-indigo-600 to-violet-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-200 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <p class="text-indigo-100 font-bold uppercase tracking-widest text-xs mb-1">Saldo Bisa Ditarik</p>
            <h2 class="text-4xl font-black tracking-tighter mb-4">Rp {{ number_format($saldoTersedia, 0, ',', '.') }}</h2>
            <p class="text-xs text-indigo-200">*Saldo dihitung dari total tiket lunas dikurangi penarikan sebelumnya.</p>
        </div>

        <div class="col-span-1 bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
            <h4 class="font-black text-slate-800 mb-4">Ajukan Penarikan</h4>
            <form action="{{ route('mitra.pencairan.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jumlah Tarik (Rp)</label>
                    <input type="number" name="jumlah" min="50000" max="{{ $saldoTersedia }}" placeholder="Min: 50.000" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm font-bold text-slate-700" required {{ $saldoTersedia < 50000 ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Rekening Tujuan</label>
                    <textarea name="info_rekening" rows="2" placeholder="Bank Mandiri - 1234567 - a.n PT TravelKu" class="w-full rounded-xl border-slate-200 bg-slate-50 text-xs text-slate-700" required {{ $saldoTersedia < 50000 ? 'disabled' : '' }}></textarea>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-indigo-200 transition text-sm disabled:bg-slate-300 disabled:shadow-none" {{ $saldoTersedia < 50000 ? 'disabled' : '' }}>
                    Kirim Permintaan
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl mb-6 font-bold text-sm animate-fade-in-up">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h4 class="font-black text-slate-800 text-lg">Riwayat Penarikan Dana</h4>
        </div>
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-[10px] uppercase font-bold tracking-widest">
                <tr>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Jumlah (Rp)</th>
                    <th class="px-6 py-4">Tujuan Rekening</th>
                    <th class="px-6 py-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-sm">
                @forelse($withdrawals as $w)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4 font-bold text-slate-500">{{ \Carbon\Carbon::parse($w->created_at)->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 font-black text-slate-800">Rp {{ number_format($w->jumlah, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-slate-500 text-xs">{{ $w->info_rekening }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($w->status == 'disetujui')
                            <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Berhasil</span>
                        @elseif($w->status == 'ditolak')
                            <span class="bg-rose-100 text-rose-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Ditolak</span>
                        @else
                            <span class="bg-amber-100 text-amber-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Diproses</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400 italic">Belum ada riwayat penarikan dana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-mitra-layout>