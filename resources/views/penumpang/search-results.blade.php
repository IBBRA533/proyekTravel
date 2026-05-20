<x-app-layout>
    <div class="bg-blue-600 pb-16 pt-8 shadow-inner">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('penumpang.dashboard') }}" class="text-blue-200 hover:text-white flex items-center gap-2 text-sm font-bold mb-4 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Ubah Pencarian
            </a>
            
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between text-white gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-black flex items-center gap-3">
                        {{ $pencarian['asal'] }} 
                        <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        {{ $pencarian['tujuan'] }}
                    </h1>
                    <p class="text-blue-100 font-medium mt-1 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ \Carbon\Carbon::parse($pencarian['tanggal'])->translatedFormat('l, d F Y') }}
                    </p>
                </div>
                <div class="bg-white/10 px-4 py-2 rounded-xl backdrop-blur-sm border border-white/20">
                    <span class="font-bold text-lg">{{ $pencarian['jumlah_kursi'] }}</span> Penumpang
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10 pb-12">
        
        @if($jadwals->isEmpty())
            <div class="bg-white rounded-3xl shadow-xl p-12 text-center border border-slate-100">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Maaf, Jadwal Tidak Ditemukan</h3>
                <p class="text-slate-500 mt-2">Tidak ada travel yang berangkat pada tanggal tersebut. Coba ubah tanggal atau rute pencarian Anda.</p>
                <a href="{{ route('penumpang.dashboard') }}" class="inline-block mt-6 bg-blue-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-blue-700 transition">Kembali Mencari</a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($jadwals as $jadwal)
                <div x-data="{ showSeats: false }" class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg transition-all">
                    
                    <div class="p-6 md:p-8 flex flex-col md:flex-row justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="bg-blue-50 text-blue-600 px-3 py-1 rounded-lg text-sm font-bold border border-blue-100">Mitra: {{ $jadwal->nama_supir }}</div>
                                <div class="text-slate-500 text-sm font-medium flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                    {{ $jadwal->jenis_mobil }}
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-6">
                                <div>
                                    <h4 class="text-2xl font-black text-slate-800">{{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }}</h4>
                                    <p class="text-sm text-slate-500 font-medium">{{ $jadwal->kota_asal }}</p>
                                </div>
                                <div class="flex-1 border-t-2 border-dashed border-slate-300 relative min-w-[50px] md:min-w-[100px]">
                                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-white px-2 text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <h4 class="text-2xl font-black text-slate-800">Estimasi</h4>
                                    <p class="text-sm text-slate-500 font-medium">{{ $jadwal->kota_tujuan }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col justify-between items-start md:items-end border-t md:border-t-0 md:border-l border-slate-100 pt-6 md:pt-0 md:pl-6 shrink-0">
                            <div class="text-left md:text-right mb-4 md:mb-0">
                                <p class="text-sm text-slate-500 font-medium mb-1">Harga per kursi</p>
                                <h3 class="text-2xl font-black text-blue-600">Rp {{ number_format($jadwal->harga_tiket, 0, ',', '.') }}</h3>
                                <p class="text-xs text-emerald-600 font-bold mt-1 bg-emerald-50 inline-block px-2 py-1 rounded">Sisa {{ $jadwal->total_kursi }} Kursi</p>
                            </div>
                            
                            <button @click="showSeats = !showSeats" class="w-full md:w-auto bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg active:scale-95">
                                <span x-text="showSeats ? 'Tutup Denah' : 'Pilih Kursi'"></span>
                            </button>
                        </div>
                    </div>

                    <div x-show="showSeats" x-collapse x-cloak class="border-t border-slate-200 bg-slate-50 p-6 md:p-8">
                        <h4 class="font-bold text-slate-800 mb-4">Silakan pilih {{ $pencarian['jumlah_kursi'] }} kursi Anda</h4>
                        
                        <div class="flex flex-col md:flex-row gap-8 items-start">
                            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm w-full md:w-auto">
                                <div class="flex justify-end mb-6 pb-6 border-b border-slate-100">
                                    <div class="w-12 h-12 bg-slate-200 rounded-lg flex items-center justify-center text-slate-400 font-bold border-2 border-slate-300" title="Supir">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-3 gap-4">
                                    <button class="w-12 h-12 bg-white rounded-lg flex items-center justify-center text-slate-600 font-bold border-2 border-slate-300 hover:border-blue-500 hover:bg-blue-50 transition cursor-pointer focus:bg-blue-600 focus:text-white focus:border-blue-600">1</button>
                                    <div></div> <button class="w-12 h-12 bg-white rounded-lg flex items-center justify-center text-slate-600 font-bold border-2 border-slate-300 hover:border-blue-500 hover:bg-blue-50 transition cursor-pointer focus:bg-blue-600 focus:text-white focus:border-blue-600">2</button>
                                    
                                    <button class="w-12 h-12 bg-white rounded-lg flex items-center justify-center text-slate-600 font-bold border-2 border-slate-300 hover:border-blue-500 hover:bg-blue-50 transition cursor-pointer focus:bg-blue-600 focus:text-white focus:border-blue-600">3</button>
                                    <button class="w-12 h-12 bg-rose-50 rounded-lg flex items-center justify-center text-rose-400 font-bold border-2 border-rose-200 cursor-not-allowed" title="Sudah Dipesan">4</button> <button class="w-12 h-12 bg-white rounded-lg flex items-center justify-center text-slate-600 font-bold border-2 border-slate-300 hover:border-blue-500 hover:bg-blue-50 transition cursor-pointer focus:bg-blue-600 focus:text-white focus:border-blue-600">5</button>
                                </div>
                            </div>

                            <div class="flex-1">
                                <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
                                    <h4 class="font-bold text-blue-800 mb-2">Detail Pembayaran</h4>
                                    <div class="flex justify-between items-center py-2 border-b border-blue-200/50">
                                        <span class="text-blue-600">Tiket ({{ $pencarian['jumlah_kursi'] }}x)</span>
                                        <span class="font-bold text-blue-900">Rp {{ number_format($jadwal->harga_tiket * $pencarian['jumlah_kursi'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-3 mt-2">
                                        <span class="font-black text-blue-900">Total Harga</span>
                                        <span class="font-black text-2xl text-blue-600">Rp {{ number_format($jadwal->harga_tiket * $pencarian['jumlah_kursi'], 0, ',', '.') }}</span>
                                    </div>
                                    
                                    <form action="#" method="POST" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
                                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition-all active:scale-95">
                                            Lanjut Pembayaran
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>