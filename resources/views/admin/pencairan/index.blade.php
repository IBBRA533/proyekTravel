<x-admin-layout>
    @section('page_title', 'Approval Pencairan Dana')

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl mb-6 font-bold text-sm animate-fade-in-up">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h4 class="font-black text-slate-800 text-lg">Daftar Permintaan Transfer ke Mitra</h4>
            <p class="text-xs text-slate-500 font-medium mt-1">Pastikan Anda sudah mentransfer uang ke rekening tujuan sebelum menekan tombol Setujui.</p>
        </div>
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-[10px] uppercase font-bold tracking-widest">
                <tr>
                    <th class="px-6 py-4">Mitra Travel</th>
                    <th class="px-6 py-4 text-right">Jumlah Tarik</th>
                    <th class="px-6 py-4">Info Rekening Tujuan</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-center">Aksi (Admin)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-sm">
                @forelse($withdrawals as $w)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4">
                        <div class="font-black text-slate-800">{{ $w->nama_travel }}</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase">{{ \Carbon\Carbon::parse($w->created_at)->diffForHumans() }}</div>
                    </td>
                    <td class="px-6 py-4 text-right font-black text-rose-600">Rp {{ number_format($w->jumlah, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-slate-600 font-medium text-xs">{{ $w->info_rekening }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($w->status == 'pending')
                            <span class="bg-amber-100 text-amber-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Menunggu</span>
                        @elseif($w->status == 'disetujui')
                            <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Selesai</span>
                        @else
                            <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-full text-[10px] font-black uppercase">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($w->status == 'pending')
                            <div class="flex justify-center gap-2">
                                <form action="{{ route('admin.pencairan.update', $w->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white p-2 rounded-xl shadow-lg shadow-emerald-200 transition" title="Tandai Sudah Ditransfer" onclick="return confirm('Sudah transfer ke rekening Mitra?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                                <form action="{{ route('admin.pencairan.update', $w->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white p-2 rounded-xl shadow-lg shadow-rose-200 transition" title="Tolak">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-slate-400 italic">No action</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400 italic">Belum ada permintaan pencairan dana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>