<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - TravelKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .animate-slide-in-left {
            animation: slideInLeft 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }

        .sidebar-link-active {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(37, 99, 235, 0.02) 100%);
            position: relative;
        }
        .sidebar-link-active::after {
            content: '';
            position: absolute;
            left: 0;
            top: 25%;
            height: 50%;
            width: 4px;
            background: #2563eb;
            border-radius: 0 4px 4px 0;
            box-shadow: 2px 0 10px rgba(37, 99, 235, 0.4);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] antialiased text-slate-800 selection:bg-blue-500 selection:text-white">

    <div class="min-h-screen flex overflow-hidden">
        
        <aside class="w-80 bg-white border-r border-slate-200 flex flex-col z-30 animate-slide-in-left relative">
            <div class="absolute top-[-10%] left-[-10%] w-40 h-40 bg-blue-400/5 blur-[100px] rounded-full"></div>

            <div class="h-24 flex items-center px-10 relative">
                <div class="group flex items-center gap-3 cursor-pointer">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-xl shadow-blue-200 group-hover:rotate-12 transition-all duration-500">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h1 class="font-black text-2xl text-slate-800 tracking-tighter">Travel<span class="text-blue-600">Ku</span></h1>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-4">
                <p class="px-4 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Management Systems</p>
                
                <nav class="space-y-1.5">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'sidebar-link-active text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                        <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-blue-600' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        </div>
                        <span class="tracking-tight">Overview Dashboard</span>
                    </a>

                    <a href="{{ route('admin.keuangan') }}" 
                       class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.keuangan') ? 'sidebar-link-active text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                        <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-300 {{ request()->routeIs('admin.keuangan') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-blue-600' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="tracking-tight">Laporan Keuangan</span>
                    </a>

                    <a href="{{ route('admin.travel.index') }}" 
                       class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.travel.*') ? 'sidebar-link-active text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                        <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-300 {{ request()->routeIs('admin.travel.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-blue-600' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <span class="tracking-tight">Kemitraan Travel</span>
                    </a>

                    <a href="{{ route('admin.rute.index') }}" 
                       class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.rute.*') ? 'sidebar-link-active text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                        <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-300 {{ request()->routeIs('admin.rute.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-blue-600' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        </div>
                        <span class="tracking-tight">Master Rute</span>
                    </a>
                    <a href="{{ route('admin.monitor-jadwal') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.monitor-jadwal') ? 'sidebar-link-active text-blue-700 bg-blue-50/50' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
    <div class="flex items-center gap-3 w-full">
        <svg class="w-5 h-5 opacity-70 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span>Monitor Jadwal</span>
    </div>
</a>
<a href="{{ route('admin.armada.index') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.armada.*') ? 'sidebar-link-active text-blue-700 bg-blue-50/50' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
    <div class="flex items-center gap-3 w-full">
        <svg class="w-5 h-5 opacity-70 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        <span>Master Armada</span>
    </div>
</a>
<a href="{{ route('admin.penumpang.index') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.penumpang.*') ? 'sidebar-link-active text-blue-700 bg-blue-50/50' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
    <div class="flex items-center gap-3 w-full">
        <svg class="w-5 h-5 opacity-70 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <span>Data Penumpang</span>
    </div>
</a>

                    <a href="{{ route('admin.pembayaran') }}" 
                       class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.pembayaran') ? 'sidebar-link-active text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                        <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-300 {{ request()->routeIs('admin.pembayaran') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-blue-600' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <span class="tracking-tight">Verifikasi Tiket</span>
                    </a>

                    <a href="{{ route('admin.pencairan') }}" 
                       class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 {{ request()->routeIs('admin.pencairan') ? 'sidebar-link-active text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                        <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-300 {{ request()->routeIs('admin.pencairan') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400 group-hover:bg-white group-hover:text-blue-600' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                        </div>
                        <span class="tracking-tight">Approval Saldo</span>
                    </a>
                </nav>
            </div>

            <div class="p-8 border-t border-slate-100 bg-slate-50/50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="group flex items-center justify-center gap-3 w-full px-4 py-4 rounded-2xl font-black text-xs uppercase tracking-widest text-rose-500 border border-rose-100 bg-white hover:bg-rose-500 hover:text-white hover:shadow-xl hover:shadow-rose-200 transition-all duration-500 active:scale-95">
                        <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar Sistem
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            
            <header class="h-24 bg-white/70 backdrop-blur-xl border-b border-slate-200 flex items-center justify-between px-12 z-20 sticky top-0 animate-fade-in-up">
                <div class="flex flex-col">
                    <h2 class="font-black text-2xl text-slate-800 tracking-tight">@yield('page_title', 'Overview')</h2>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-1">TravelKu Admin Center</p>
                </div>
                
                <div class="flex items-center gap-6">
                    <div class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 cursor-pointer hover:bg-white hover:shadow-lg transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>

                    <div class="flex items-center gap-4 bg-slate-50 p-1.5 pr-6 rounded-2xl border border-slate-100 hover:shadow-lg transition-all cursor-pointer">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-xl flex items-center justify-center shadow-lg shadow-blue-200 font-black text-xl border-2 border-white">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="hidden md:block">
                            <p class="text-sm font-black text-slate-800 leading-tight">{{ Auth::user()->name ?? 'Administrator' }}</p>
                            <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.1em] mt-0.5">Primary Superuser</p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto bg-slate-50/50">
                <div class="max-w-[1600px] mx-auto p-12 opacity-0 animate-fade-in-up" style="animation-delay: 0.2s;">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>

</body>
</html>