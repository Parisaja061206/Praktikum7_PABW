<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Usulan Inovasi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('usulans.update', $usulan) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <x-input-label for="judul_usulan" value="Judul Usulan" />
                        <x-text-input id="judul_usulan" name="judul_usulan" type="text" class="mt-1 block w-full"
                            :value="$usulan->judul_usulan" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="kategori" value="Kategori" />
                        <x-text-input id="kategori" name="kategori" type="text" class="mt-1 block w-full"
                            :value="$usulan->kategori" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="lokasi_proyek" value="Lokasi / Wilayah" />
                        <x-text-input id="lokasi_proyek" name="lokasi_proyek" type="text" class="mt-1 block w-full"
                            :value="$usulan->lokasi_proyek" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="deskripsi" value="Deskripsi Lengkap" />
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                            required>{{ $usulan->deskripsi }}</textarea>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="status" value="Status Verifikasi Usulan" />
                        <select id="status" name="status"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="Diajukan" {{ $usulan->status == 'Diajukan' ? 'selected' : '' }}>Diajukan
                            </option>
                            <option value="Ditinjau" {{ $usulan->status == 'Ditinjau' ? 'selected' : '' }}>Ditinjau
                            </option>
                            <option value="Disetujui" {{ $usulan->status == 'Disetujui' ? 'selected' : '' }}>Disetujui
                            </option>
                            <option value="Ditolak" {{ $usulan->status == 'Ditolak' ? 'selected' : '' }}>Ditolak
                            </option>
                        </select>
                    </div>

                    <div class="mb-6">
                        @if ($usulan->lampiran_berkas)
                            <p class="text-sm mb-2">File Saat Ini: <a
                                    href="{{ asset('storage/' . $usulan->lampiran_berkas) }}" target="_blank"
                                    class="text-indigo-600 underline">Lihat File</a></p>
                        @endif
                        <x-input-label for="lampiran_berkas" value="Ganti Lampiran (Opsional)" />
                        <input id="lampiran_berkas" name="lampiran_berkas" type="file" class="mt-1 block w-full">
                    </div>

                    <x-primary-button>Perbarui Usulan</x-primary-button>
                    <a href="{{ route('usulans.index') }}" class="ms-3 text-gray-600 hover:underline">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
