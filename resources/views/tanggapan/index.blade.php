<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Verifikasi & Tanggapi Pengaduan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div
                            class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm">
                            <p class="font-bold">Berhasil!</p>
                            <p class="text-sm">{{ session('success') }}</p>
                        </div>
                    @endif
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-gray-400 text-sm uppercase tracking-widest">
                                <th class="px-4 py-2">Pelapor</th>
                                <th class="px-4 py-2">Tgl Kejadian</th>
                                <th class="px-4 py-2">Isi Laporan</th>
                                <th class="px-4 py-2 text-center">Status</th>
                                <th class="px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengaduans as $item)
                                <tr class="bg-gray-50 hover:bg-gray-100 transition duration-200">
                                    <td class="px-4 py-4 rounded-l-xl font-bold text-gray-700">
                                        {{ $item->user->name }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-600">
                                        {{ $item->tgl_pengaduan }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-600 truncate max-w-xs">
                                        {{ $item->isi_laporan }}
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        @if($item->status == '0')
                                            <span
                                                class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs font-bold uppercase">Pending</span>
                                        @elseif($item->status == 'proses')
                                            <span
                                                class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-xs font-bold uppercase">Proses</span>
                                        @else
                                            <span
                                                class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-bold uppercase">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 rounded-r-xl text-center">
                                        @if($item->status == '0' || $item->status == 'proses')
                                            <a href="{{ route('tanggapan.show', $item->id) }}"
                                                class="text-indigo-600 font-bold hover:underline">
                                                Tanggapi
                                            </a>
                                        @else
                                            <span class="text-gray-400 italic">Sudah Ditanggapi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>