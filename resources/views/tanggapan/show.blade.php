<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Beri Tanggapan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 p-8">

                <div class="mb-8 border-b pb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ $pengaduan->user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $pengaduan->tgl_pengaduan }}</p>
                        </div>
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-full text-xs font-bold uppercase">
                            NIK: {{ $pengaduan->user->nik }}
                        </span>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-gray-700 leading-relaxed">{{ $pengaduan->isi_laporan }}</p>
                    </div>
                    @if($pengaduan->foto)
                        <div class="mt-4">
                            <p class="text-xs font-bold text-gray-400 mb-2 uppercase">Bukti Foto:</p>
                            @if($pengaduan->foto)
                                {{-- Arahkan langsung ke folder assets/pengaduan --}}
                                <img src="{{ asset('assets/pengaduan/' . $pengaduan->foto) }}" alt="Bukti Pengaduan"
                                    class="rounded-xl shadow-sm max-h-64 object-cover border border-gray-100">
                            @else
                                <p class="text-sm text-gray-500 italic">Tidak ada foto bukti.</p>
                            @endif
                        </div>
                    @endif
                </div>

                <form action="{{ route('tanggapan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="pengaduan_id" value="{{ $pengaduan->id }}">

                    <div class="mb-4">
                        <x-input-label for="isi_tanggapan" :value="__('Isi Tanggapan/Balasan')" />
                        <textarea id="isi_tanggapan" name="isi_tanggapan" rows="5"
                            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm"
                            required placeholder="Tulis jawaban atau instruksi untuk pelapor..."></textarea>
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('tanggapan.index') }}"
                            class="mr-4 text-sm text-gray-600 hover:underline">Kembali</a>
                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 rounded-xl px-6 py-3">
                            {{ __('Kirim Tanggapan') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>