<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelKu - Pesan Tiket Mudah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900 selection:bg-blue-500 selection:text-white">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                
                <div class="flex items-center gap-8">
                    <div class="shrink-0 flex items-center gap-2">
                        <div class="w-8 h-8 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h1 class="font-black text-xl text-slate-800 tracking-tighter">Travel<span class="text-blue-600">Ku</span></h1>
                    </div>
                    
                    <div class="hidden sm:flex space-x-2 h-full ml-4">
                        <a href="{{ route('penumpang.dashboard') }}" 
                           class="inline-flex items-center px-4 pt-1 border-b-2 {{ request()->routeIs('penumpang.dashboard') ? 'border-blue-600 text-blue-700 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 font-semibold' }} text-sm transition duration-200">
                            Cari Travel
                        </a>
                        <a href="{{ route('penumpang.riwayat') }}" 
                           class="inline-flex items-center px-4 pt-1 border-b-2 {{ request()->routeIs('penumpang.riwayat') ? 'border-blue-600 text-blue-700 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 font-semibold' }} text-sm transition duration-200">
                            Riwayat Pesanan
                        </a>
                    </div>
                </div>

                <div class="hidden sm:flex sm:items-center sm:ml-6 gap-4">
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <div class="text-sm font-bold text-slate-700">{{ Auth::user()->name ?? 'Penumpang' }}</div>
                            <div class="text-[10px] font-bold text-blue-500 uppercase tracking-widest">Akun Reguler</div>
                        </div>
                        <div class="w-9 h-9 bg-slate-100 text-slate-600 rounded-full flex items-center justify-center font-bold border border-slate-200">
                            {{ substr(Auth::user()->name ?? 'P', 0, 1) }}
                        </div>
                    </div>
                    
                    <div class="h-6 w-px bg-slate-200"></div>

                   <a href="{{ route('logout.aman') }}" class="text-sm font-bold text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-4 py-2 rounded-xl transition flex items-center gap-1">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
    Keluar
</a>
                </div>
                
            </div>
        </div>
    </nav>

    @if (isset($header))
        <header class="bg-white shadow-sm border-b border-slate-100">
            <div class="max-w-6xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endif

    <main>
        {{ $slot }}
    </main>

</body>
</html>