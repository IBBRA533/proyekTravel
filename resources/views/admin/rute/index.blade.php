<x-admin-layout>
    @section('page_title', 'Master Data Rute')

    {{-- Notifikasi Status --}}
    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-2xl mb-8 animate-fade-in-up flex items-center gap-3">
            <div class="bg-emerald-500 text-white p-1 rounded-full shadow-lg shadow-emerald-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="text-emerald-700 font-bold text-sm">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-2xl mb-8 animate-fade-in-up flex items-center gap-3">
            <div class="bg-rose-500 text-white p-1 rounded-full shadow-lg shadow-rose-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <p class="text-rose-700 font-bold text-sm">{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        
        {{-- Form Tambah Rute --}}
        <div class="lg:col-span-1">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 lg:sticky lg:top-32 transition-all hover:shadow-xl hover:shadow-slate-200/50">
                <div class="mb-8">
                    <h4 class="font-black text-slate-800 text-xl tracking-tight">Tambah Rute Baru</h4>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Registrasi Jalur Operasional</p>
                </div>
                
                <form action="{{ route('admin.rute.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1 group-focus-within:text-blue-600 transition-colors">Kota/Titik Asal</label>
                        <input type="text" name="titik_asal" placeholder="CONTOH: MEDAN" 
                            class="w-full rounded-2xl border-slate-100 bg-slate-50 p-4 text-sm font-bold text-slate-700 uppercase focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" required>
                    </div>
                    
                    <div class="flex justify-center -my-3 relative z-10">
                        <div class="w-10 h-10 bg-white border border-slate-100 rounded-2xl shadow-md flex items-center justify-center text-blue-600 animate-bounce">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1 group-focus-within:text-blue-600 transition-colors">Kota/Titik Tujuan</label>
                        <input type="text" name="titik_tujuan" placeholder="CONTOH: SIANTAR" 
                            class="w-full rounded-2xl border-slate-100 bg-slate-50 p-4 text-sm font-bold text-slate-700 uppercase focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" required>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:to-blue-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-200 hover:shadow-blue-300 hover:-translate-y-1 transition-all duration-300 uppercase text-[11px] tracking-widest mt-4">
                        Simpan Master Rute
                    </button>
                </form>
            </div>
        </div>

        {{-- Tabel Daftar Rute (Fixed Layout - No Scroll) --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-xl hover:shadow-slate-200/50">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                    <div>
                        <h4 class="font-black text-slate-800 text-xl tracking-tight">Daftar Rute Aktif</h4>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Database Jalur TravelKu</p>
                    </div>
                    <span class="bg-blue-100 text-blue-700 font-black text-[10px] px-4 py-2 rounded-xl uppercase tracking-widest">{{ count($rute) }} Total</span>
                </div>
                
                <div class="w-full overflow-hidden">
                    <table class="w-full table-fixed border-collapse">
                        <thead>
                            <tr class="bg-white text-slate-400 text-[10px] uppercase font-black tracking-[0.2em] border-b border-slate-100">
                                <th class="px-6 py-6 text-left w-5/12">Keberangkatan</th>
                                <th class="px-2 py-6 text-center w-1/12"></th>
                                <th class="px-6 py-6 text-left w-4/12">Tujuan</th>
                                <th class="px-6 py-6 text-right w-2/12">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($rute as $r)
                            <tr class="group hover:bg-blue-50/30 transition-all duration-300">
                                <td class="px-6 py-6">
                                    <div class="font-black text-slate-700 text-sm uppercase break-words">{{ $r->titik_asal }}</div>
                                </td>
                                <td class="px-2 py-6 text-center text-slate-300 group-hover:text-blue-500 transition-colors">
                                    <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="font-black text-slate-700 text-sm uppercase break-words">{{ $r->titik_tujuan }}</div>
                                </td>
                                <td class="px-6 py-6 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button onclick="openEditModal('{{ $r->id }}', '{{ $r->titik_asal }}', '{{ $r->titik_tujuan }}')" 
                                            class="w-9 h-9 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center hover:bg-amber-500 hover:text-white hover:shadow-lg transition-all duration-300 shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        <form action="{{ route('admin.rute.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus rute permanen?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-9 h-9 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center hover:bg-rose-500 hover:text-white hover:shadow-lg transition-all duration-300 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-20 text-center text-slate-400 font-bold italic tracking-tight uppercase text-xs">Belum ada rute aktif di database.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT RUTE --}}
    <div id="modal-edit-rute" style="display:none;" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md z-[999] flex items-center justify-center p-4 transition-all duration-500">
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="modal-edit-content">
            <div class="p-8 bg-slate-50/50 border-b border-slate-100 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-black text-slate-800 tracking-tight tracking-widest uppercase text-sm">Edit Master Rute</h3>
                </div>
                <button onclick="closeEditModal()" class="w-10 h-10 flex items-center justify-center rounded-2xl bg-white text-slate-400 hover:text-rose-500 hover:shadow-lg transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <form id="form-edit-rute" method="POST" class="p-8 space-y-6">
                @csrf @method('PATCH')
                <div class="group">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Titik Asal Keberangkatan</label>
                    <input type="text" name="titik_asal" id="input_asal" 
                        class="w-full rounded-2xl border-slate-100 bg-slate-50 p-4 text-sm font-bold text-slate-700 uppercase focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none shadow-sm" required>
                </div>
                <div class="group">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Titik Lokasi Tujuan</label>
                    <input type="text" name="titik_tujuan" id="input_tujuan" 
                        class="w-full rounded-2xl border-slate-100 bg-slate-50 p-4 text-sm font-bold text-slate-700 uppercase focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none shadow-sm" required>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeEditModal()" 
                        class="flex-1 py-4 font-black text-slate-400 bg-slate-50 rounded-2xl hover:bg-slate-100 hover:text-slate-600 transition-all duration-300 uppercase text-[11px] tracking-widest">
                        Batalkan
                    </button>
                    <button type="submit" 
                        class="flex-[2] py-4 font-black text-white bg-blue-600 rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all duration-300 uppercase text-[11px] tracking-widest">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, asal, tujuan) {
            const modal = document.getElementById('modal-edit-rute');
            const content = document.getElementById('modal-edit-content');
            const form = document.getElementById('form-edit-rute');
            
            // Mencari input berdasarkan ID yang benar
            const inputAsal = document.getElementById('input_asal');
            const inputTujuan = document.getElementById('input_tujuan');

            // Mengisi value input dari parameter
            form.action = `/admin/rute/${id}`;
            inputAsal.value = asal;
            inputTujuan.value = tujuan;

            // Efek Animasi Muncul
            modal.style.display = 'flex';
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeModalEscape(e) {
            if (e.key === "Escape") closeEditModal();
        }

        function closeEditModal() {
            const modal = document.getElementById('modal-edit-rute');
            const content = document.getElementById('modal-edit-content');
            
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }
        
        window.addEventListener('keydown', closeModalEscape);
    </script>
</x-admin-layout>