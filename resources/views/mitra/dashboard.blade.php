<x-app-layout>
    {{-- Background dasar diubah menjadi lebih soft (slate-50) agar kartu putih lebih menonjol --}}
    <div class="py-8 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen font-sans">
        <div class="max-w-7xl mx-auto space-y-8">

            {{-- ======================================================= --}}
            {{-- 1. HEADER & TOMBOL STATUS (Desain Premium)              --}}
            {{-- ======================================================= --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white p-6 sm:p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight flex items-center gap-3">
                        Halo, <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
                            {{ Auth::user()->name ?? Auth::user()->nama_travel }}
                        </span> 
                        <span class="inline-block animate-bounce origin-bottom">👋</span>
                    </h2>
                    <p class="text-slate-500 font-medium mt-1 text-sm">Semoga hari ini penuh dengan perjalanan yang aman dan lancar.</p>
                </div>
                
                {{-- Tombol Toggle Status (Desain Mirip Switch Digital) --}}
                <div>
                    <form action="{{ route('mitra.toggle_status') }}" method="POST">
                        @csrf
                        <button type="submit" class="group relative inline-flex items-center gap-3 px-6 py-3.5 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-widest border transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5
                            {{ Auth::user()->is_active 
                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:shadow-emerald-500/20' 
                                : 'bg-white text-slate-500 border-slate-200 hover:shadow-slate-200' }}"
                            title="Klik untuk mengubah status Anda">
                            
                            {{-- Indikator Lampu --}}
                            <span class="relative flex h-3.5 w-3.5">
                                @if(Auth::user()->is_active)
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                @endif
                                <span class="relative inline-flex rounded-full h-3.5 w-3.5 {{ Auth::user()->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                            </span>
                            
                            <span>{{ Auth::user()->is_active ? 'Status: Lapangan (Live)' : 'Status: Sedang Offline' }}</span>
                            
                            {{-- Icon Hover State --}}
                            <div class="absolute inset-0 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-sm
                                {{ Auth::user()->is_active ? 'bg-red-500/90 text-white' : 'bg-emerald-500/90 text-white' }}">
                                <span class="text-[10px]">{{ Auth::user()->is_active ? 'MATIKAN MODE LAPANGAN?' : 'AKTIFKAN MODE LAPANGAN?' }}</span>
                            </div>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Alert Success --}}
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-100 p-4 rounded-2xl animate-fade-in-down flex items-center gap-3 shadow-sm">
                    <div class="bg-emerald-500 text-white p-1.5 rounded-full shadow-md">
                        <i class="fa-solid fa-check text-xs"></i>
                    </div>
                    <p class="text-emerald-700 font-bold text-sm">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                
                {{-- ======================================================= --}}
                {{-- 2. KIRI: KARTU AKSI & RINGKASAN (Lebih Interaktif)      --}}
                {{-- ======================================================= --}}
                <div class="lg:col-span-1 space-y-6">
                    
                    {{-- Kartu Masuk Mode Lapangan (Deep Gradient + Glow) --}}
                    <div class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 rounded-[2.5rem] p-8 text-white shadow-xl shadow-blue-500/20 overflow-hidden group">
                        {{-- Elemen Dekoratif --}}
                        <div class="absolute -right-8 -top-8 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-all duration-500"></div>
                        <div class="absolute -left-8 -bottom-8 w-32 h-32 bg-indigo-500/40 rounded-full blur-xl"></div>
                        
                        <div class="absolute right-4 bottom-4 opacity-10 transform group-hover:scale-110 group-hover:-translate-x-2 transition-all duration-700 pointer-events-none">
                            <i class="fa-solid fa-van-shuttle text-[100px]"></i>
                        </div>
                        
                        <div class="relative z-10">
                            <div class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-md px-3 py-1.5 rounded-full border border-white/20 mb-6">
                                <i class="fa-solid fa-bolt text-yellow-300 text-[10px]"></i>
                                <span class="text-blue-50 text-[9px] font-black uppercase tracking-widest">Akses Cepat</span>
                            </div>
                            
                            <h3 class="text-2xl sm:text-3xl font-black mb-2 leading-tight drop-shadow-sm">Mulai Perjalanan</h3>
                            <p class="text-blue-100/80 text-xs font-medium mb-8">Buka manifes dan lihat daftar jemputan Anda hari ini.</p>
                            
                            <a href="{{ route('mitra.jadwal_aktif') }}" class="inline-flex items-center justify-between w-full bg-white text-blue-700 hover:bg-slate-50 font-black py-4 px-6 rounded-2xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 group/btn">
                                <span class="uppercase text-xs tracking-widest">Buka Manifes</span>
                                <div class="w-8 h-8 bg-blue-50 rounded-full flex items-center justify-center group-hover/btn:bg-blue-600 group-hover/btn:text-white transition-colors">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- Kotak Pendapatan Lunas --}}
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-slate-100 flex items-center gap-5 group cursor-default">
                        <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-500 text-emerald-500 group-hover:text-white transition-colors duration-300 rounded-2xl flex items-center justify-center text-2xl shadow-inner border border-emerald-100">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Pendapatan Lunas</p>
                            <p class="text-2xl font-black text-slate-800">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    {{-- Kotak Penumpang Hari Ini --}}
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-slate-100 flex items-center gap-5 group cursor-default">
                        <div class="w-14 h-14 bg-amber-50 group-hover:bg-amber-500 text-amber-500 group-hover:text-white transition-colors duration-300 rounded-2xl flex items-center justify-center text-2xl shadow-inner border border-amber-100">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Penumpang Hari Ini</p>
                            <p class="text-2xl font-black text-slate-800">{{ $penumpangHariIni ?? 0 }} <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Kursi</span></p>
                        </div>
                    </div>

                </div>

                {{-- ======================================================= --}}
                {{-- 3. KANAN: TABEL PESANAN (Lebih Clean & Spaced Out)      --}}
                {{-- ======================================================= --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden h-full flex flex-col">
                        
                        <div class="p-6 sm:p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                            <div>
                                <h4 class="font-black text-slate-800 text-xl tracking-tight flex items-center gap-2">
                                    <i class="fa-solid fa-clock-rotate-left text-blue-500"></i> Pesanan Terbaru
                                </h4>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">5 Transaksi terakhir di armada Anda</p>
                            </div>
                        </div>
                        
                        <div class="w-full overflow-x-auto flex-1 p-2">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="text-slate-400 text-[9px] uppercase font-black tracking-[0.2em] border-b border-dashed border-slate-200">
                                        <th class="px-6 py-4">Penumpang</th>
                                        <th class="px-6 py-4">Rute & Waktu</th>
                                        <th class="px-6 py-4 text-center">Kursi</th>
                                        <th class="px-6 py-4 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-dashed divide-slate-100">
                                    @forelse ($recentOrders ?? [] as $order)
                                    <tr class="hover:bg-slate-50 transition-colors group/row">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 font-black flex items-center justify-center text-xs border border-blue-100 group-hover/row:scale-110 transition-transform">
                                                    {{ substr($order->customer, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="font-black text-slate-700 text-sm capitalize">{{ strtolower($order->customer) }}</div>
                                                    <div class="text-[9px] font-bold text-slate-400 tracking-wider uppercase">{{ \Carbon\Carbon::parse($order->created_at)->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-700 text-xs flex items-center gap-1.5">
                                                {{ $order->titik_asal }} <i class="fa-solid fa-arrow-right text-slate-300 text-[10px]"></i> {{ $order->titik_tujuan }}
                                            </div>
                                            <div class="text-[10px] font-black text-blue-500 mt-1 flex items-center gap-1">
                                                <i class="fa-regular fa-calendar text-[10px]"></i> {{ \Carbon\Carbon::parse($order->jam_berangkat)->format('d M, H:i') }}
                                            </div>
                                        </td>
                                        
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center justify-center w-6 h-6 bg-slate-100 text-slate-600 font-black text-xs rounded-md">
                                                {{ $order->jumlah_kursi }}
                                            </span>
                                        </td>
                                        
                                        <td class="px-6 py-4 text-right">
                                            {{-- Badges Status yang Jauh Lebih Cantik --}}
                                            @if($order->status == 'lunas' || $order->status_pembayaran == 'lunas')
                                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-100 text-emerald-600 text-[9px] font-black px-2.5 py-1 rounded-full uppercase tracking-widest">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Lunas
                                                </span>
                                            @elseif($order->status == 'menunggu' || $order->status_pembayaran == 'menunggu')
                                                <span class="inline-flex items-center gap-1.5 bg-amber-50 border border-amber-100 text-amber-600 text-[9px] font-black px-2.5 py-1 rounded-full uppercase tracking-widest">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Pending
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 bg-slate-100 border border-slate-200 text-slate-600 text-[9px] font-black px-2.5 py-1 rounded-full uppercase tracking-widest">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> {{ $order->status }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-16 text-center">
                                            <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-50 border border-slate-100 rounded-[1.5rem] mb-4 text-slate-300 group-hover:scale-110 transition-transform">
                                                <i class="fa-solid fa-inbox text-2xl"></i>
                                            </div>
                                            <p class="text-slate-500 font-black text-sm">TIDAK ADA PESANAN</p>
                                            <p class="text-slate-400 text-xs font-medium mt-1">Belum ada aktivitas tiket untuk rute Anda saat ini.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>