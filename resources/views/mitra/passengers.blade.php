<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight italic uppercase">
                Manifest Penumpang: <span class="text-blue-600">{{ $schedule->travelRoute->titik_asal }} &rarr; {{ $schedule->travelRoute->titik_tujuan }}</span>
            </h2>
            <a href="{{ route('mitra.jadwal_aktif') }}" class="text-xs font-black uppercase tracking-widest bg-slate-100 text-slate-500 px-4 py-2 rounded-xl hover:bg-slate-200 transition">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Alert Notifikasi Jika Sukses Update Status --}}
            @if(session('success'))
                <div class="bg-emerald-100 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-[1.5rem] flex items-center gap-3 font-bold text-sm shadow-sm mb-6">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Info Header --}}
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex flex-wrap gap-8">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Jam Berangkat</p>
                    <p class="font-black text-slate-800">{{ \Carbon\Carbon::parse($schedule->jam_berangkat)->format('H:i') }} WIB</p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Supir / Armada</p>
                    <p class="font-black text-slate-800">{{ $schedule->nama_supir }} ({{ $schedule->plat_nomor }})</p>
                </div>
            </div>

            {{-- Daftar Penumpang --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($bookings as $booking)
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 hover:border-blue-200 transition-all group flex flex-col justify-between">
                    
                    <div>
                        {{-- Profil & Kontak --}}
                        <div class="flex justify-between items-start mb-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center font-black text-blue-600 uppercase">
                                    {{ substr($booking->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <h4 class="font-black text-slate-800 text-lg uppercase italic leading-tight">{{ $booking->user->name }}</h4>
                                    <p class="text-xs font-bold text-blue-500 uppercase tracking-widest">{{ $booking->user->nomor_wa }}</p>
                                </div>
                            </div>
                            
                            {{-- Tombol WA Cerdas (Otomatis ubah 0 jadi 62) --}}
                            @php
                                $waNumber = $booking->user->nomor_wa ?? '';
                                if(str_starts_with($waNumber, '0')) {
                                    $waNumber = '62' . substr($waNumber, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $waNumber }}?text=Halo%20kak%20{{ urlencode($booking->user->name) }},%20saya%20supir%20travel.%20Posisi%20jemputnya%20sesuai%20aplikasi%20ya?" target="_blank" class="p-3 bg-emerald-500 text-white rounded-2xl shadow-lg shadow-emerald-200 hover:scale-110 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.588-5.946 0-6.556 5.332-11.888 11.888-11.888 3.176 0 6.161 1.237 8.404 3.48s3.481 5.229 3.481 8.404c0 6.556-5.332 11.888-11.888 11.888-2.01 0-3.986-.511-5.741-1.483l-6.243 1.708zm6.204-3.61l.347.206c1.559.927 3.344 1.417 5.176 1.417 5.485 0 9.948-4.463 9.948-9.948s-4.463-9.948-9.948-9.948c-2.656 0-5.153 1.034-7.029 2.91s-2.91 4.373-2.91 7.029c0 1.897.51 3.743 1.478 5.358l.226.378-.992 3.623 3.712-.965z"/></svg>
                            </a>
                        </div>

                        {{-- Alamat Jemput --}}
                        <div class="bg-slate-50 p-5 rounded-3xl mb-4 border border-slate-100 group-hover:bg-blue-50/30 transition-colors">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Alamat Jemput</p>
                            <p class="text-sm font-bold text-slate-700 leading-relaxed italic">
                                {{ $booking->alamat_jemput ?? 'Ambil di Loket / Belum diisi' }}
                            </p>
                        </div>

                        {{-- Keuangan --}}
                        <div class="flex justify-between items-center mb-6">
                            <div class="px-4 py-2 bg-slate-100 rounded-xl">
                                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Sisa Bayar</p>
                                <p class="text-sm font-black text-slate-800">Rp {{ number_format($booking->sisa_tagihan ?? 0, 0, ',', '.') }}</p>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest {{ $booking->status_pembayaran == 'lunas' ? 'text-emerald-500' : 'text-amber-500' }}">
                                ● {{ $booking->status_pembayaran ?? 'Menunggu' }}
                            </span>
                        </div>
                    </div>

                    {{-- TOMBOL AKSI: UPDATE STATUS LAPANGAN --}}
                    <div class="border-t border-slate-100 pt-5 mt-auto">
                        <form action="{{ route('mitra.booking.updateStatus', $booking->id) }}" method="POST" class="w-full">
                            @csrf
                            @method('PATCH')
                            
                            @if(in_array($booking->status, ['lunas', 'menunggu']))
                                {{-- Tombol Naik --}}
                                <input type="hidden" name="status" value="berangkat">
                                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 active:bg-black text-white font-black py-4 rounded-2xl text-xs uppercase tracking-widest shadow-md transition-all">
                                    Konfirmasi Naik
                                </button>
                                
                            @elseif($booking->status == 'berangkat')
                                {{-- Tombol Tiba --}}
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-black py-4 rounded-2xl text-xs uppercase tracking-widest shadow-md transition-all">
                                    Tiba di Tujuan (Selesai)
                                </button>
                                
                            @elseif($booking->status == 'selesai')
                                {{-- Tombol Terkunci --}}
                                <div class="w-full bg-emerald-50 text-emerald-600 font-black py-4 rounded-2xl text-xs uppercase tracking-widest text-center border border-emerald-200">
                                    <i class="fa-solid fa-check"></i> Perjalanan Selesai
                                </div>
                            @endif
                        </form>
                    </div>
                    
                </div>
                @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-slate-400 font-bold uppercase italic tracking-widest text-xs">Belum ada penumpang yang memesan.</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>