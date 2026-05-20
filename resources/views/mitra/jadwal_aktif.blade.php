<x-app-layout>
    <div class="min-h-screen bg-slate-50 pb-24 font-sans">
        
        {{-- ========================================== --}}
        {{-- 1. HEADER (BIRU GELAP DENGAN GREETING)     --}}
        {{-- ========================================== --}}
        <div class="bg-[#1e40af] rounded-b-[2.5rem] pt-10 pb-32 px-4 sm:px-6 relative shadow-lg">
            <div class="max-w-5xl mx-auto flex flex-col md:flex-row md:items-start justify-between gap-6">
                
                {{-- Sisi Kiri: Teks Sapaan & Judul --}}
                <div>
                    <h1 class="text-white/90 text-lg sm:text-xl font-medium mb-3 flex items-center gap-2">
                        Halo, {{ explode(' ', Auth::user()->name)[0] ?? 'Mitra' }}! <i class="fa-solid fa-car-side text-white"></i>
                    </h1>
                    <h2 class="text-white text-3xl sm:text-4xl font-black tracking-tight mb-2">Tugas Hari Ini</h2>
                    <p class="text-blue-100/80 text-sm">Tetap fokus dan perhatikan keselamatan penumpang.</p>
                </div>

                {{-- Sisi Kanan: Tombol Toggle Status Lapangan --}}
                <div>
                    <form action="{{ route('mitra.toggle_status') }}" method="POST">
                        @csrf
                        <button type="submit" class="border border-yellow-400/50 bg-[#0f172a]/40 backdrop-blur-md rounded-2xl p-2.5 flex items-center gap-3 text-left hover:bg-[#0f172a]/60 transition-all shadow-lg group">
                            <div class="w-12 h-12 bg-gradient-to-br from-yellow-300 to-yellow-500 rounded-xl flex items-center justify-center text-slate-900 shadow-inner group-hover:scale-105 transition-transform">
                                <i class="fa-solid fa-satellite-dish text-xl"></i>
                            </div>
                            <div class="pr-4">
                                <p class="text-[10px] text-yellow-400 font-bold tracking-widest uppercase">Mode Lapangan</p>
                                <p class="text-white font-black text-sm flex items-center gap-2 mt-0.5">
                                    {{ Auth::user()->is_active ? 'LIVE / AKTIF' : 'OFFLINE' }}
                                    <span class="w-2.5 h-2.5 rounded-full {{ Auth::user()->is_active ? 'bg-emerald-400 animate-pulse shadow-[0_0_8px_rgba(52,211,153,0.8)]' : 'bg-slate-500' }}"></span>
                                </p>
                            </div>
                        </button>
                    </form>
                </div>

            </div>
        </div>

        {{-- ========================================== --}}
        {{-- 2. KARTU RINGKASAN MENGAMBANG (FLOATING)   --}}
        {{-- ========================================== --}}
        <div class="max-w-5xl mx-auto px-4 sm:px-6 -mt-20 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                
                {{-- Kartu 1: Jadwal --}}
                <div class="bg-white rounded-[1.5rem] p-5 shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fa-regular fa-calendar-check"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold mb-1">Jadwal Mendatang</p>
                        <p class="text-xl font-black text-slate-800 leading-none">{{ $schedules->count() }} Tugas</p>
                    </div>
                </div>

                {{-- Kartu 2: Penumpang --}}
                <div class="bg-white rounded-[1.5rem] p-5 shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold mb-1">Penumpang Hari Ini</p>
                        <p class="text-xl font-black text-slate-800 leading-none">{{ $schedules->sum('bookings_count') }} Kursi</p>
                    </div>
                </div>

                {{-- Kartu 3: Pendapatan Sementara --}}
                {{-- Kartu 3: Pendapatan Bulan Ini --}}
                <div class="bg-white rounded-[1.5rem] p-5 shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div>
                        <p class="text-[10px] sm:text-xs text-slate-500 font-bold mb-1 uppercase tracking-widest">Pendapatan Bulan Ini</p>
                        <p class="text-xl sm:text-2xl font-black text-slate-800 leading-none truncate">
                            Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- ========================================== --}}
        {{-- 3. KONTEN UTAMA (DAFTAR JADWAL / KOSONG)   --}}
        {{-- ========================================== --}}
        <div class="max-w-5xl mx-auto px-4 sm:px-6 mt-8">
            
            @if($schedules->isEmpty())
                {{-- TAMPILAN JIKA BEBAS TUGAS (HERO BANNER) --}}
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    {{-- Ilustrasi / Gambar Pengganti --}}
                    <div class="h-48 sm:h-64 bg-slate-100 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#94a3b8 2px, transparent 2px); background-size: 30px 30px;"></div>
                        <i class="fa-solid fa-couch text-7xl text-slate-300 relative z-10 transform -scale-x-100"></i>
                        <i class="fa-solid fa-mug-hot text-3xl text-slate-400 relative z-10 ml-4 mb-8"></i>
                    </div>
                    {{-- Teks Info --}}
                    <div class="p-8 sm:p-10 text-center max-w-2xl mx-auto">
                        <h3 class="text-2xl sm:text-3xl font-black text-slate-800 mb-3">Belum Ada Jadwal, {{ explode(' ', Auth::user()->name)[0] }}! 🎉</h3>
                        <p class="text-slate-500 font-medium mb-8">Tidak ada jadwal keberangkatan untuk hari ini. Nikmati waktu istirahatmu sebelum tugas berikutnya tiba.</p>
                        <a href="{{ route('mitra.dashboard') }}" class="inline-block w-full sm:w-auto px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg hover:shadow-blue-500/30 transition-all uppercase tracking-widest text-xs">
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            @else
                {{-- TAMPILAN JIKA ADA TUGAS --}}
                <div class="space-y-6">
                    @foreach($schedules as $schedule)
                        <div class="bg-white rounded-[1.5rem] shadow-sm hover:shadow-md border border-slate-200/60 overflow-hidden transition-shadow duration-300 max-w-3xl mx-auto">
                            
                            {{-- Baris 1: Waktu & Ikon --}}
                            <div class="p-5 sm:p-6 flex justify-between items-center border-b border-slate-100">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-blue-50 text-blue-600 flex items-center justify-center rounded-xl border border-blue-100 shadow-sm flex-shrink-0">
                                        <i class="fa-solid fa-van-shuttle text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Keberangkatan</p>
                                        <p class="font-black text-slate-800 text-lg leading-tight">{{ \Carbon\Carbon::parse($schedule->jam_berangkat)->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block bg-blue-100 text-blue-700 font-black text-lg px-3 py-1 rounded-lg border border-blue-200">
                                        {{ \Carbon\Carbon::parse($schedule->jam_berangkat)->format('H:i') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Baris 2: Rute Perjalanan --}}
                            <div class="p-5 sm:p-6 bg-slate-50/50">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="w-2/5">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Titik Awal</p>
                                        <p class="font-bold text-slate-700 text-sm sm:text-base line-clamp-1" title="{{ $schedule->travelRoute->titik_asal ?? 'Asal' }}">
                                            {{ $schedule->travelRoute->titik_asal ?? 'Asal' }}
                                        </p>
                                    </div>
                                    <div class="w-1/5 flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-arrow-right text-slate-300 text-sm mb-1"></i>
                                        <div class="w-full h-px border-t border-dashed border-slate-300"></div>
                                    </div>
                                    <div class="w-2/5 text-right">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Tujuan</p>
                                        <p class="font-bold text-slate-700 text-sm sm:text-base line-clamp-1" title="{{ $schedule->travelRoute->titik_tujuan ?? 'Tujuan' }}">
                                            {{ $schedule->travelRoute->titik_tujuan ?? 'Tujuan' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Baris 3: Status Kendaraan --}}
                            <div class="p-5 sm:p-6 grid grid-cols-2 gap-4 border-t border-slate-100">
                                <div>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Armada</p>
                                    <p class="font-bold text-slate-800 text-sm flex items-center gap-2">
                                        <i class="fa-regular fa-id-card text-slate-400"></i> {{ $schedule->plat_nomor }}
                                    </p>
                                </div>
                                <div>
                                    @php
                                        $isFull = $schedule->bookings_count >= $schedule->kapasitas_kursi;
                                    @endphp
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Penumpang</p>
                                    <p class="font-bold text-slate-800 text-sm flex items-center gap-2">
                                        <i class="fa-solid fa-users {{ $isFull ? 'text-red-500' : 'text-emerald-500' }}"></i> 
                                        <span class="{{ $isFull ? 'text-red-500 font-black' : 'text-slate-800' }}">
                                            {{ $schedule->bookings_count }}
                                        </span> 
                                        / {{ $schedule->kapasitas_kursi }} Kursi
                                    </p>
                                </div>
                            </div>

                            {{-- Tombol Manifes --}}
                            <div class="p-4 bg-white border-t border-slate-100">
                                <a href="{{ route('mitra.passengers', $schedule->id) }}" class="flex items-center justify-center gap-2 w-full bg-slate-800 hover:bg-slate-900 active:bg-black text-white font-bold py-3.5 rounded-xl text-xs uppercase tracking-widest transition-colors duration-200">
                                    Lihat Daftar Penumpang <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        
    </div>
</x-app-layout>