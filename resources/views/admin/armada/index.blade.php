<x-admin-layout>
    @section('page_title', 'Master Kelas Armada')

    <div class="max-w-7xl mx-auto space-y-8">
        
        @if (session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-2xl flex items-center gap-3">
                <div class="bg-emerald-500 text-white p-1 rounded-full"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                <p class="text-emerald-700 font-bold text-sm">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            {{-- Form Tambah Armada --}}
            <div class="lg:col-span-1">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 sticky top-10">
                    <h4 class="font-black text-slate-800 text-xl mb-1">Tambah Tipe Mobil</h4>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-6">Standarisasi Kapasitas Travel</p>
                    
                    <form action="{{ route('admin.armada.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Tipe Mobil (Misal: Innova Reborn)</label>
                            <input type="text" name="nama_armada" class="w-full rounded-2xl border-slate-100 bg-slate-50 p-4 text-sm font-bold text-slate-700 outline-none focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Maksimal Kursi Penumpang</label>
                            <input type="number" name="kapasitas_maksimal" placeholder="Cth: 6" class="w-full rounded-2xl border-slate-100 bg-slate-50 p-4 text-sm font-bold text-slate-700 outline-none focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all" required>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-blue-700 shadow-xl shadow-blue-200 transition-all">Simpan Tipe Mobil</button>
                    </form>
                </div>
            </div>

            {{-- Tabel Daftar Armada --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">
                                <th class="px-8 py-5 w-1/2">Nama Armada / Tipe Mobil</th>
                                <th class="px-8 py-5 text-center">Kapasitas Maksimal</th>
                                <th class="px-8 py-5 text-right">Opsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($armadas as $armada)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-700 text-sm">{{ $armada->nama_armada }}</p>
                                            @if($armada->is_active)
                                                <span class="text-[9px] font-bold text-emerald-500 uppercase">Status: Aktif</span>
                                            @else
                                                <span class="text-[9px] font-bold text-rose-500 uppercase">Status: Dinonaktifkan</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="font-black text-slate-800 text-lg">{{ $armada->kapasitas_maksimal }}</span>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest block">Kursi</span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <form action="{{ route('admin.armada.toggle', $armada->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm {{ $armada->is_active ? 'bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white hover:shadow-rose-200' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white hover:shadow-emerald-200' }}">
                                            {{ $armada->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-8 py-20 text-center text-slate-400 font-bold italic tracking-tight uppercase text-xs">Belum ada kelas armada yang didaftarkan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</x-admin-layout>