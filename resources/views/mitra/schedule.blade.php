<x-app-layout>
    <div class="min-h-screen bg-slate-50 pb-24 font-sans">
        
        {{-- HEADER MANIFES --}}
        <div class="bg-blue-600 rounded-b-[2.5rem] pt-8 pb-24 px-4 sm:px-6 relative shadow-sm">
            <div class="max-w-3xl mx-auto">
                
                {{-- Tombol Kembali --}}
                <div class="flex items-center gap-4 mb-6">
                    <a href="{{ route('mitra.jadwal_aktif') }}" class="w-10 h-10 bg-white/10 hover:bg-white/20 active:bg-white/30 rounded-full flex items-center justify-center text-white transition">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <h2 class="text-2xl font-black text-white tracking-tight">Daftar Jemputan</h2>
                </div>
                
                {{-- Info Rute Singkat --}}
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 text-white shadow-inner">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-blue-200 mb-1">Rute Perjalanan</p>
                    <p class="text-xl sm:text-2xl font-black flex items-center flex-wrap gap-2">
                        {{ $schedule->travelRoute->titik_asal }} 
                        <i class="fa-solid fa-arrow-right text-sm text-blue-300"></i> 
                        {{ $schedule->travelRoute->titik_tujuan }}
                    </p>
                    <div class="flex items-center gap-4 mt-3 pt-3 border-t border-white/10">
                        <p class="text-sm font-bold text-blue-50 flex items-center gap-1.5">
                            <i class="fa-regular fa-clock text-blue-300"></i> {{ \Carbon\Carbon::parse($schedule->jam_berangkat)->format('H:i') }} WIB
                        </p>
                        <p class="text-sm font-bold text-blue-50 flex items-center gap-1.5">
                            <i class="fa-solid fa-car-side text-blue-300"></i> {{ $schedule->plat_nomor }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- LIST PENUMPANG --}}
        <div class="max-w-3xl mx-auto px-4 sm:px-6 -mt-14 relative z-10">
            
            <div class="flex justify-between items-end mb-4 px-2">
                <h3 class="font-black text-slate-800 text-lg">Manifes Penumpang</h3>
                <span class="bg-blue-100 text-blue-700 font-black text-xs px-3 py-1 rounded-full shadow-sm">
                    {{ $bookings->sum('jumlah_kursi') }} Kursi Terisi
                </span>
            </div>

            @if($bookings->isEmpty())
                <div class="bg-white rounded-3xl p-10 text-center border border-slate-100 shadow-sm">
                    <i class="fa-solid fa-clipboard-question text-5xl text-slate-300 mb-4"></i>
                    <p class="text-slate-500 font-bold">Belum ada penumpang yang terdaftar di jadwal ini.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($bookings as $index => $booking)
                        <div class="bg-white rounded-[1.5rem] p-5 sm:p-6 shadow-sm hover:shadow-md border border-slate-200/60 transition-shadow">
                            
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex gap-4">
                                    {{-- Nomor Urut --}}
                                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 font-black flex items-center justify-center flex-shrink-0 border border-slate-200">
                                        {{ $index + 1 }}
                                    </div>
                                    {{-- Info Penumpang --}}
                                    <div>
                                        <h4 class="font-black text-slate-800 text-lg leading-tight mb-1">{{ $booking->user->name ?? 'Anonim' }}</h4>
                                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                                            Booking ID: <span class="text-slate-600">#{{ substr($booking->id, 0, 8) }}</span>
                                        </p>
                                    </div>
                                </div>
                                {{-- Jumlah Kursi --}}
                                <div class="text-right flex-shrink-0">
                                    <span class="bg-indigo-50 text-indigo-600 font-black px-2.5 py-1 rounded-lg text-xs border border-indigo-100">
                                        {{ $booking->jumlah_kursi }} Kursi
                                    </span>
                                </div>
                            </div>

                            {{-- Aksi Supir: Hubungi Penumpang --}}
                            <div class="mt-5 pt-5 border-t border-slate-100 flex gap-3">
                                {{-- Tombol WhatsApp --}}
                                @php
                                    // Pastikan format nomor WA benar (ganti 0 dengan 62 di awal jika perlu)
                                    $waNumber = $booking->user->nomor_wa ?? '';
                                    if(str_starts_with($waNumber, '0')) {
                                        $waNumber = '62' . substr($waNumber, 1);
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $waNumber }}?text=Halo%20kak%20{{ urlencode($booking->user->name) }},%20saya%20supir%20travel%20yang%20akan%20menjemput%20kakak%20hari%20ini.%20Apakah%20titik%20jemputnya%20sudah%20sesuai?" 
                                   target="_blank"
                                   class="flex-1 bg-emerald-50 hover:bg-emerald-500 text-emerald-600 hover:text-white border border-emerald-200 hover:border-emerald-500 font-black py-3 rounded-xl text-xs uppercase tracking-widest flex items-center justify-center gap-2 transition-colors">
                                    <i class="fa-brands fa-whatsapp text-lg"></i> Hubungi WA
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>