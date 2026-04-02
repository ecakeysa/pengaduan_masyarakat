<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pengaduan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-6 bg-white shadow-sm rounded-2xl border border-gray-100">
                <h3 class="text-lg font-bold mb-4">Buat Laporan Baru</h3>
                @if ($errors->any())
                    <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-xl">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-xl">
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <textarea name="isi_laporan" class="w-full rounded-xl border-gray-200 mb-4"
                        placeholder="Apa yang ingin Anda laporkan?" required></textarea>
                    <input type="file" name="foto" class="mb-4 block w-full text-sm text-gray-500" required>
                    <button type="submit"
                        class="bg-black text-white px-6 py-2 rounded-xl font-bold hover:bg-gray-800 transition">
                        Kirim Pengaduan
                    </button>
                </form>
            </div>

            <div class="p-6 bg-white shadow-sm rounded-2xl border border-gray-100">
                <h3 class="font-semibold text-lg text-gray-800 mb-4">Riwayat Laporan Anda</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 uppercase text-xs font-bold border-b border-gray-50">
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Isi Laporan</th>
                                <th class="px-4 py-3">Foto</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm">
                            @forelse ($pengaduans as $p)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="px-4 py-4">{{ $p->tg_pengaduan->format('d M Y') }}</td>
                                    <td class="px-4 py-4">{{ Str::limit($p->isi_laporan, 50) }}</td>
                                    <td class="px-4 py-4">
                                        <img src="{{ asset('assets/pengaduan/' . $p->foto) }}" 
     class="w-16 h-16 object-cover rounded-lg shadow-sm"
     onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        @if($p->status == '0')
                                            <span
                                                class="px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-bold">Menunggu</span>
                                        @elseif($p->status == 'proses')
                                            <span
                                                class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-bold">Proses</span>
                                        @else
                                            <span
                                                class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-bold">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-gray-400 italic">Belum ada riwayat laporan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>