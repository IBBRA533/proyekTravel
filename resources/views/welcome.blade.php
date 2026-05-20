<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelKu - Pesan Travel Antar Kota Lebih Mudah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Animasi mengambang yang sangat halus dan elegan */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        /* Pola background titik-titik samar (Dot Pattern) */
        .bg-pattern {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800 overflow-x-hidden selection:bg-blue-500 selection:text-white relative">

    <div class="fixed inset-0 bg-pattern opacity-40 pointer-events-none z-0"></div>

    <div class="fixed top-[-10%] left-[-5%] w-[30rem] h-[30rem] rounded-full bg-blue-400/20 blur-[100px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-5%] w-[30rem] h-[30rem] rounded-full bg-teal-400/20 blur-[100px] pointer-events-none z-0"></div>

    <nav class="fixed w-full z-50 top-0 transition duration-300 bg-white/80 backdrop-blur-lg border-b border-slate-200/50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="bg-blue-600 text-white p-2 rounded-xl shadow-md shadow-blue-600/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <a href="/" class="text-2xl font-black tracking-tighter text-slate-900">
                        Travel<span class="text-blue-600">Ku</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-semibold text-slate-600 hover:text-blue-600 transition">Dashboard Saya</a>
                        @else
                            <a href="{{ route('login') }}" class="font-semibold text-slate-600 hover:text-blue-600 transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-600 text-white font-bold px-6 py-2.5 rounded-full hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/30 transition transform hover:-translate-y-0.5">Daftar Sekarang</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="relative z-10 pt-32 pb-20 lg:pt-40 lg:pb-28 min-h-screen flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div class="text-center lg:text-left pr-0 lg:pr-8">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50 border border-blue-100 text-blue-700 text-sm font-semibold mb-6 shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-500"></span>
                    </span>
                    Platform Reservasi Travel #1
                </div>
                <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 tracking-tight mb-6 leading-tight">
                    Perjalanan Antar Kota, <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-teal-500">Semakin Mudah & Pasti.</span>
                </h1>
                <p class="text-lg text-slate-600 mb-10 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Pesan tiket dari HP-mu, tentukan titik jemput spesifik, dan biarkan sopir kami yang datang menghampiri. Selamat tinggal nunggu lama di pinggir jalan!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white font-bold text-lg px-8 py-4 rounded-xl shadow-lg shadow-blue-600/30 hover:bg-blue-700 hover:-translate-y-1 transition duration-300">
                        Cari Tiket Sekarang
                    </a>
                    <a href="{{ route('register') }}" class="bg-white border-2 border-slate-200 text-slate-700 font-bold text-lg px-8 py-4 rounded-xl hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50 transition duration-300">
                        Jadi Mitra Travel
                    </a>
                </div>
            </div>

            <div class="relative w-full max-w-[360px] mx-auto hidden lg:block animate-float">
                <div class="bg-white p-2 rounded-[2.5rem] shadow-2xl border border-slate-100 relative">
                    <div class="absolute top-4 left-1/2 -translate-x-1/2 w-20 h-5 bg-slate-100 rounded-full z-20"></div>
                    
                    <div class="bg-slate-50 rounded-[2rem] overflow-hidden border border-slate-100 h-[650px] relative">
                        <div class="bg-blue-600 pt-12 pb-6 px-6 text-white rounded-b-3xl shadow-md">
                            <p class="text-sm text-blue-100 mb-1">Mau ke mana hari ini?</p>
                            <h2 class="text-xl font-bold">Cari Rute Travel</h2>
                        </div>

                        <div class="relative -mt-4 mx-4 bg-white rounded-2xl shadow-sm border border-slate-100 p-4 z-10">
                            <div class="space-y-4">
                                <div class="relative">
                                    <div class="absolute left-3 top-3 text-blue-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    </div>
                                    <input type="text" value="Medan" disabled class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2.5 pl-10 pr-3 text-slate-800 font-semibold text-sm">
                                </div>
                                <div class="relative">
                                    <div class="absolute left-3 top-3 text-teal-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    </div>
                                    <input type="text" value="Siantar" disabled class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2.5 pl-10 pr-3 text-slate-800 font-semibold text-sm">
                                </div>
                                <button class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl shadow-md text-sm">Cari Travel</button>
                            </div>
                        </div>

                        <div class="px-4 mt-6">
                            <h3 class="text-sm font-bold text-slate-800 mb-3">Travel Tersedia (2)</h3>
                            
                            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 mb-3 relative overflow-hidden">
                                <div class="absolute right-0 top-0 bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-1 rounded-bl-lg">KAPASITAS: 7</div>
                                <div class="flex justify-between items-center mb-2">
                                    <p class="font-black text-lg text-slate-800">08:00 <span class="text-xs font-normal text-slate-500">WIB</span></p>
                                    <p class="font-bold text-teal-600">Rp 50.000</p>
                                </div>
                                <p class="text-xs text-slate-500 mb-3">Mitra Jaya Travel</p>
                                <button class="w-full bg-slate-900 text-white text-xs font-bold py-2 rounded-lg">Pesan Tiket</button>
                            </div>

                            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 opacity-60">
                                <div class="absolute right-0 top-0 bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-1 rounded-bl-lg">KAPASITAS: 7</div>
                                <div class="flex justify-between items-center mb-2">
                                    <p class="font-black text-lg text-slate-800">14:00 <span class="text-xs font-normal text-slate-500">WIB</span></p>
                                    <p class="font-bold text-teal-600">Rp 50.000</p>
                                </div>
                                <p class="text-xs text-slate-500 mb-3">Bintang Utama Travel</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="absolute -right-12 top-20 bg-white p-3 rounded-2xl shadow-xl border border-slate-100 animate-pulse">
                    <div class="flex items-center gap-3">
                        <div class="bg-green-100 p-2 rounded-full text-green-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Status</p>
                            <p class="text-sm font-bold text-slate-800">Pasti Dijemput</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <section class="py-20 bg-white relative z-10 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900">Kenapa Naik Travel lewat Aplikasi?</h2>
                <p class="mt-4 text-lg text-slate-500">Inovasi yang menghubungkan sopir travel tradisional dengan teknologi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-lg hover:border-blue-100 transition duration-300">
                    <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-blue-200 text-white">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Titik Jemput Akurat</h3>
                    <p class="text-slate-600 leading-relaxed">Tentukan sendiri di mana kamu mau dijemput. Data langsung masuk ke <i>manifest</i> digital sopir.</p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-lg hover:border-teal-100 transition duration-300">
                    <div class="w-14 h-14 bg-teal-500 rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-teal-200 text-white">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Bebas Overbooking</h3>
                    <p class="text-slate-600 leading-relaxed">Sistem otomatis memantau kapasitas kursi. Kalau kamu sudah booking dari aplikasi, kursimu aman.</p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-lg hover:border-indigo-100 transition duration-300">
                    <div class="w-14 h-14 bg-indigo-500 rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-indigo-200 text-white">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Fleksibel untuk Mitra</h3>
                    <p class="text-slate-600 leading-relaxed">Sopir tetap bisa cari penumpang di jalan. Aplikasi ini hadir memberi kepastian, bukan membatasi rezeki.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-400 py-10 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="text-xl font-black text-white tracking-tighter">Travel<span class="text-blue-500">Ku</span></span>
            </div>
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} Platform Travel Antar Kota. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>
</html>