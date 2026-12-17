<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Inovasi Kolaborasa</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="border-b pb-4">
                    <span
                        class="text-xs bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full font-bold uppercase tracking-wider">{{ $usulan->kategori }}</span>
                    <h1 class="text-3xl font-extrabold mt-3 text-gray-900">{{ $usulan->judul_usulan }}</h1>
                    <p class="text-gray-500 mt-2">Diusulkan oleh: <strong>{{ $usulan->user->name }}</strong> pada
                        {{ $usulan->created_at->format('d M Y') }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-md border">
                    <div>
                        <p class="text-sm text-gray-500">Lokasi Pelaksanaan</p>
                        <p class="font-semibold text-gray-800">📍 {{ $usulan->lokasi_proyek }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status Saat Ini</p>
                        <p class="font-bold text-gray-800">{{ $usulan->status }}</p>
                    </div>
                </div>

                <div class="pt-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Deskripsi & Tujuan</h3>
                    <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $usulan->deskripsi }}</p>
                </div>

                @if ($usulan->lampiran_berkas)
                    <div class="pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Dokumen Pendukung</h3>
                        <a href="{{ asset('storage/' . $usulan->lampiran_berkas) }}" target="_blank"
                            class="inline-flex items-center px-4 py-2 bg-indigo-50 border border-indigo-200 rounded-md text-indigo-700 hover:bg-indigo-100 transition">
                            📄 Buka Lampiran Berkas
                        </a>
                    </div>
                @endif

                <div class="pt-6 flex items-center justify-between border-t mt-6">
                    <a href="{{ route('usulans.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">←
                        Kembali ke Daftar</a>
                    <div class="flex space-x-3">
                        <a href="{{ route('usulans.edit', $usulan) }}"
                            class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md shadow-sm transition">Edit</a>
                        <form action="{{ route('usulans.destroy', $usulan) }}" method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus usulan ini?');">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md shadow-sm transition">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
