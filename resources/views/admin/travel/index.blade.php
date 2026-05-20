<x-admin-layout>
    @section('page_title', 'Manajemen Supir')

    <div class="py-6 space-y-6">
        
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Manajemen Supir</h2>
                <p class="text-slate-500 font-medium mt-1">Kelola data pengemudi dan akses aplikasi lapangan mereka.</p>
            </div>
            
            {{-- Tombol Tambah Supir --}}
            <button onclick="document.getElementById('modalTambahSupir').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white font-black py-3.5 px-6 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 flex items-center gap-2 uppercase tracking-widest text-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Daftarkan Supir Baru
            </button>
        </div>

        {{-- Alert Success --}}
       {{-- Alert Success --}}
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-2xl animate-fade-in-down flex items-center gap-3 shadow-sm mb-6">
                <div class="bg-emerald-500 text-white p-1.5 rounded-full shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </div>
                <p class="text-emerald-700 font-bold text-sm">{{ session('success') }}</p>
            </div>
        @endif

        {{-- TAMBAHKAN INI: Alert Error Validasi --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 p-4 rounded-2xl flex items-start gap-3 shadow-sm mb-6">
                <div class="bg-red-500 text-white p-1.5 rounded-full shadow-md mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <div>
                    <p class="text-red-700 font-bold text-sm mb-1">Gagal menyimpan data, periksa kembali:</p>
                    <ul class="list-disc list-inside text-red-600 text-xs font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Main Table Section --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden w-full">
            <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                <div>
                    <h4 class="font-black text-slate-800 text-xl tracking-tight">Daftar Supir Aktif</h4>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Total: {{ count($travels ?? []) }} Supir terdaftar</p>
                </div>
            </div>
            
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white text-slate-400 text-[10px] uppercase font-black tracking-[0.2em] border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-6">Profil Supir</th>
                            <th class="px-6 py-6">Kontak & Akun</th>
                            <th class="px-6 py-6 text-center">Status Mode</th>
                            <th class="px-8 py-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($travels ?? [] as $supir)
                        <tr class="hover:bg-blue-50/20 transition-colors group">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center text-slate-400 shadow-inner">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                    <div>
                                        <div class="font-black text-slate-800 text-sm uppercase">{{ $supir->name }}</div>
                                        <div class="text-[10px] font-bold text-slate-400 mt-0.5">Bergabung {{ \Carbon\Carbon::parse($supir->created_at)->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="font-bold text-slate-600 text-xs">{{ $supir->email }}</div>
                                <div class="text-[10px] font-black text-blue-500 mt-1 uppercase">Role: Lapangan</div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($supir->is_active)
                                    <span class="bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border border-emerald-200 shadow-sm flex items-center justify-center gap-1.5 w-fit mx-auto">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Aktif
                                    </span>
                                @else
                                    <span class="bg-slate-100 text-slate-500 px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border border-slate-200 shadow-sm w-fit mx-auto block">
                                        Off / Istirahat
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-5 text-right">
                                <form action="{{ route('admin.travel.destroy', $supir->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memberhentikan supir ini dan menghapus akunnya?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-50 hover:bg-red-500 text-red-500 hover:text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all duration-300 shadow-sm">
                                        Berhentikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-50 rounded-full mb-3 text-slate-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <p class="text-slate-400 font-bold tracking-tight">Belum ada akun supir yang didaftarkan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Tambah Supir (Sederhana) --}}
   {{-- Modal Tambah Supir --}}
<div id="modalTambahSupir" class="{{ $errors->any() ? 'flex' : 'hidden' }} fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 items-center justify-center">
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] p-8 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-black text-slate-800">Daftarkan Supir Baru</h3>
                <button onclick="document.getElementById('modalTambahSupir').classList.add('hidden')" class="text-slate-400 hover:text-red-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
           <form action="{{ route('admin.travel.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama Lengkap Supir</label>
                        <input type="text" name="name" required class="w-full bg-slate-50 border border-slate-100 rounded-xl p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nomor WhatsApp</label>
                        <input type="text" name="nomor_wa" required placeholder="Contoh: 081234567890" class="w-full bg-slate-50 border border-slate-100 rounded-xl p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Email (Untuk Login)</label>
                        <input type="email" name="email" required class="w-full bg-slate-50 border border-slate-100 rounded-xl p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Password</label>
                        <input type="password" name="password" required minlength="6" class="w-full bg-slate-50 border border-slate-100 rounded-xl p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama Travel / Armada</label>
                        <input type="text" name="nama_travel" required placeholder="Contoh: Avanza - Batang Pane" class="w-full bg-slate-50 border border-slate-100 rounded-xl p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Alamat (Pool/Domisili)</label>
                        <input type="text" name="alamat_travel" required placeholder="Contoh: Jl. Sisingamangaraja..." class="w-full bg-slate-50 border border-slate-100 rounded-xl p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg mt-6 uppercase tracking-widest text-xs transition">
                    Simpan Akun Supir
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>