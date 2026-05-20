<x-admin-layout>
    @section('page_title', 'Manajemen Penumpang')

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 bg-slate-50/30">
            <h3 class="text-xl font-black text-slate-800 uppercase italic">Daftar Penumpang Terdaftar</h3>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Pantau aktivitas dan kelola akses akun penumpang</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-white">
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">
                        <th class="px-8 py-5">Info Penumpang</th>
                        <th class="px-8 py-5 text-center">Status Akun</th>
                        <th class="px-8 py-5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($penumpangs as $p)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-black text-slate-400 uppercase text-xs">
                                    {{ substr($p->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-black text-slate-700 text-sm">{{ $p->name }}</p>
                                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter italic">{{ $p->email }} | {{ $p->nomor_wa ?? 'No WA' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            @if($p->is_banned)
                                <span class="bg-rose-100 text-rose-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest">Banned / Diblokir</span>
                            @else
                                <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest">Aktif</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right">
                            <form action="{{ route('admin.penumpang.toggle-ban', $p->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm {{ $p->is_banned ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white' }}">
                                    {{ $p->is_banned ? 'Buka Blokir' : 'Blokir Akun' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-8 py-20 text-center text-slate-400 font-bold italic uppercase text-xs">Belum ada penumpang yang terdaftar di sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>