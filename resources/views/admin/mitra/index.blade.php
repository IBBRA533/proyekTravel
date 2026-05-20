<x-admin-layout>
    @section('page_title', 'Verifikasi Mitra & Driver')

    <div class="mb-8">
        <h3 class="text-xl font-bold text-slate-800">Daftar Mitra Terdaftar</h3>
        <p class="text-sm text-slate-500">Hanya mitra terverifikasi yang jadwalnya akan muncul di sisi penumpang.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold">
                <tr>
                    <th class="px-6 py-4">Nama Mitra</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($mitras as $mitra)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-500">
                                {{ substr($mitra->name, 0, 1) }}
                            </div>
                            <span class="font-bold text-slate-700">{{ $mitra->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-500">{{ $mitra->email }}</td>
                    <td class="px-6 py-4">
                        @if($mitra->email_verified_at)
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-600 rounded-full text-xs font-black uppercase">Verified</span>
                        @else
                            <span class="px-3 py-1 bg-amber-100 text-amber-600 rounded-full text-xs font-black uppercase">Pending</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if(!$mitra->email_verified_at)
                            <form action="{{ route('admin.mitra.verifikasi', $mitra->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-4 rounded-lg shadow-md transition">
                                    Verifikasi Sekarang
                                </button>
                            </form>
                        @else
                            <button class="text-slate-400 text-xs font-bold cursor-default" disabled>Sudah Aktif</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>