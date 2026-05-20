<x-admin-layout>
    @section('page_title', 'Monitoring Operasional Travel')

    <div class="space-y-10">
        @forelse($schedules as $s)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            {{-- Header: Info Armada & Rute --}}
            <div class="p-8 border-b border-slate-100 bg-slate-50/30 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="bg-blue-600 text-white text-[10px] font-black px-3 py-1 rounded-lg uppercase tracking-widest">{{ $s->nama_pt_travel }}</span>
                        <span class="text-slate-400 font-bold text-xs">Jadwal #{{ $s->id }}</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">
                        {{ $s->titik_asal }} <span class="text-blue-600">→</span> {{ $s->titik_tujuan }}
                    </h3>
                    <p class="text-sm font-bold text-blue-600 mt-1 italic">{{ \Carbon\Carbon::parse($s->jam_berangkat)->format('H:i') }} WIB</p>
                </div>

                <div class="flex flex-wrap gap-4">
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm min-w-[150px]">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Supir Aktif</p>
                        <p class="text-xs font-black text-slate-700">{{ $s->nama_supir ?? 'Belum Ditunjuk' }}</p>
                        <p class="text-[10px] text-blue-600 font-bold">{{ $s->nomor_wa_supir ?? '-' }}</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm min-w-[150px]">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Unit Armada</p>
                        <p class="text-xs font-black text-slate-700">{{ $s->jenis_mobil ?? 'N/A' }}</p>
                        <p class="text-[10px] text-slate-500 font-bold uppercase">{{ $s->plat_nomor ?? 'No Plat' }}</p>
                    </div>
                </div>
            </div>

            {{-- Table: Manifest Penumpang (Door-to-Door) --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                            <th class="px-8 py-5">Penumpang</th>
                            <th class="px-8 py-5">Lokasi Penjemputan</th>
                            <th class="px-8 py-5 text-center">Status Bayar</th>
                            <th class="px-8 py-5 text-right">Tagihan Supir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($s->penumpang as $p)
                        <tr class="hover:bg-blue-50/20 transition-all duration-300">
                            <td class="px-8 py-6">
                                <p class="font-black text-slate-700 text-sm">{{ $p->nama_penumpang }}</p>
                                <p class="text-[10px] text-slate-400 font-bold">{{ $p->wa_penumpang }}</p>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-start gap-2 max-w-xs">
                                    <svg class="w-4 h-4 text-blue-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <p class="text-xs font-bold text-slate-600 leading-relaxed">{{ $p->alamat_jemput ?? 'Ambil di Loket' }}</p>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                @if($p->status == 'lunas')
                                    <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase">Lunas</span>
                                @else
                                    <span class="bg-amber-100 text-amber-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-tighter">DP Terbayar</span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                <p class="text-xs font-black {{ $p->sisa_tagihan > 0 ? 'text-rose-500' : 'text-slate-400' }}">
                                    Rp {{ number_format($p->sisa_tagihan, 0, ',', '.') }}
                                </p>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-16 text-center">
                                <p class="text-slate-400 font-bold italic text-xs uppercase tracking-widest">Belum ada pesanan kursi.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @empty
        <div class="bg-white p-20 rounded-[2.5rem] border border-slate-100 text-center">
            <p class="text-slate-400 font-black uppercase tracking-widest">Tidak ada operasional aktif hari ini.</p>
        </div>
        @endforelse
    </div>
</x-admin-layout>