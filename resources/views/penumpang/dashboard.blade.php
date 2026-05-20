<x-app-layout>
    <div class="relative bg-blue-600 pb-32 pt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-black text-white mb-2">
                Mau ke mana hari ini, {{ explode(' ', Auth::user()->name)[0] }}?
            </h1>
            <p class="text-blue-100 text-lg font-medium">Pesan tiket travel antar kota dengan mudah, aman, dan nyaman.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10 pb-12">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="{{ route('penumpang.search') }}" method="POST">
                    @csrf
                    <div class="flex flex-col lg:flex-row gap-4 items-end">
                        
                        <div class="flex-1 w-full">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Titik Jemput</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <select name="asal" class="pl-11 w-full rounded-2xl border-slate-200 bg-slate-50 hover:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 h-14 font-semibold text-slate-700 transition-all cursor-pointer" required>
                                    <option value="" disabled selected>Pilih Kota Asal...</option>
                                    @foreach($kotaAsal as $asal)
                                        <option value="{{ $asal }}">{{ $asal }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex-1 w-full">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Kota Tujuan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <select name="tujuan" class="pl-11 w-full rounded-2xl border-slate-200 bg-slate-50 hover:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 h-14 font-semibold text-slate-700 transition-all cursor-pointer" required>
                                    <option value="" disabled selected>Pilih Kota Tujuan...</option>
                                    @foreach($kotaTujuan as $tujuan)
                                        <option value="{{ $tujuan }}">{{ $tujuan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex-1 w-full">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Tanggal Berangkat</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <input type="date" name="tanggal" min="{{ date('Y-m-d') }}" class="pl-11 w-full rounded-2xl border-slate-200 bg-slate-50 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 h-14 font-semibold text-slate-700 transition-all cursor-pointer" required>
                            </div>
                        </div>

                        <div class="w-full lg:w-40">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Penumpang</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <select name="jumlah_kursi" class="pl-11 w-full rounded-2xl border-slate-200 bg-slate-50 h-14 font-semibold text-slate-700 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all cursor-pointer" required>
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                    <option value="3">3 Orang</option>
                                    <option value="4">4 Orang</option>
                                </select>
                            </div>
                        </div>

                        <div class="w-full lg:w-auto">
                            <button type="submit" class="w-full lg:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold h-14 px-8 rounded-2xl shadow-xl shadow-blue-600/30 transition-all active:scale-95 flex items-center justify-center gap-2 border border-blue-500">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Cari Tiket
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="bg-slate-50 p-8 border-t border-slate-100">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-600 shrink-0"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
                        <div><h4 class="font-bold text-slate-800">Aman & Nyaman</h4><p class="text-xs text-slate-500">Mitra supir pilihan.</p></div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600 shrink-0"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></div>
                        <div><h4 class="font-bold text-slate-800">Jemput di Rumah</h4><p class="text-xs text-slate-500">Titik jemput fleksibel.</p></div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                        <div><h4 class="font-bold text-slate-800">Harga Terbaik</h4><p class="text-xs text-slate-500">Hemat & Transparan.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>