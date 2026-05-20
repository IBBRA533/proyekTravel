<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Tiket & Pesanan') }}
            </h2>
            <a href="{{ route('penumpang.dashboard') }}" class="text-sm bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 shadow transition">&plus; Cari Tiket Baru</a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl font-bold text-sm mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl font-bold text-sm mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if($bookings->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($bookings as $booking)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col">
                            
                            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-4 text-white flex justify-between items-center">
                                <div>
                                    <p class="text-xs text-blue-200 uppercase font-bold tracking-wider">Mitra Travel</p>
                                    <h3 class="font-bold text-lg">{{ $booking->schedule->travelRoute->mitra->name ?? 'Mitra Travel' }}</h3>
                                </div>
                                <div class="text-right">
                                    <span class="px-3 py-1 text-xs font-bold rounded-full uppercase tracking-wider
                                        {{ strtolower($booking->status) == 'lunas' || strtolower($booking->status) == 'selesai' ? 'bg-green-400 text-green-900' : 
                                          (strtolower($booking->status) == 'berangkat' ? 'bg-blue-400 text-blue-900' : 
                                          (strtolower($booking->status) == 'batal' || strtolower($booking->status) == 'ditolak' ? 'bg-red-400 text-red-900' : 'bg-yellow-400 text-yellow-900')) }}">
                                        {{ $booking->status }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-5 flex-1">
                                <div class="flex justify-between items-center mb-4">
                                    <div class="text-center w-2/5">
                                        <p class="text-2xl font-black text-gray-800">{{ \Carbon\Carbon::parse($booking->schedule->jam_berangkat)->format('H:i') }}</p>
                                        <p class="text-sm text-gray-500 font-medium truncate">{{ $booking->schedule->travelRoute->titik_asal }}</p>
                                    </div>
                                    <div class="w-1/5 flex justify-center text-gray-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </div>
                                    <div class="text-center w-2/5">
                                        <p class="text-2xl font-black text-gray-800">Tujuan</p>
                                        <p class="text-sm text-gray-500 font-medium truncate">{{ $booking->schedule->travelRoute->titik_tujuan }}</p>
                                    </div>
                                </div>

                                <hr class="border-dashed border-gray-200 my-4">

                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Titik Jemput:</span>
                                        <span class="font-semibold text-gray-800 text-right">{{ $booking->titik_jemput }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Titik Turun:</span>
                                        <span class="font-semibold text-gray-800 text-right">{{ $booking->titik_turun }}</span>
                                    </div>
                                    <div class="flex justify-between pt-2 mt-2 border-t border-gray-100">
                                        <span class="text-gray-500 font-medium">Total Harga:</span>
                                        <span class="font-black text-blue-600 text-lg">Rp {{ number_format($booking->schedule->harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="px-5 pb-5">
                                @if(in_array(strtolower($booking->status), ['menunggu', 'pending', 'belum dibayar']))
                                    @if(empty($booking->bukti_transfer))
                                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                                            <p class="text-xs font-bold text-blue-800 mb-2">Upload Bukti Transfer (Max 2MB)</p>
                                            <form action="{{ route('penumpang.upload-pembayaran', $booking->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
                                                @csrf
                                                <input type="file" name="bukti_transfer" accept="image/jpeg,image/png,image/jpg" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer bg-white rounded-md border border-gray-200" required>
                                                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md text-xs font-bold hover:bg-blue-700 transition shadow-md">
                                                    Kirim Bukti Pembayaran
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="bg-yellow-50 p-3 rounded-xl border border-yellow-200 text-center">
                                            <p class="text-xs font-bold text-yellow-700">⏳ Sedang diverifikasi oleh Admin. Harap tunggu.</p>
                                        </div>
                                    @endif
                                @elseif(in_array(strtolower($booking->status), ['lunas', 'selesai']))
                                    <button class="w-full bg-green-50 text-green-700 border border-green-200 py-3 rounded-xl text-sm font-bold hover:bg-green-100 transition flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        Cetak E-Ticket
                                    </button>
                                @endif
                            </div>

                            <div class="bg-gray-50 p-3 text-center text-xs text-gray-400 font-medium border-t border-gray-100 mt-auto">
                                Dipesan pada: {{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y, H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    <h3 class="text-lg font-bold text-gray-800">Belum Ada Tiket</h3>
                    <p class="text-gray-500 mt-2">Anda belum melakukan pemesanan travel apapun.</p>
                    <a href="{{ route('penumpang.dashboard') }}" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">Cari Travel Sekarang</a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>