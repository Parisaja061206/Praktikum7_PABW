<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ajukan Usulan Inovasi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('usulans.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <x-input-label for="judul_usulan" value="Judul Usulan" />
                        <x-text-input id="judul_usulan" name="judul_usulan" type="text" class="mt-1 block w-full" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="kategori" value="Kategori" />
                        <select id="kategori" name="kategori" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="Infrastruktur Kota">Infrastruktur Kota</option>
                            <option value="Lingkungan & Kebersihan">Lingkungan & Kebersihan</option>
                            <option value="Smart City & Teknologi">Smart City & Teknologi</option>
                            <option value="Sosial & Pemberdayaan">Sosial & Pemberdayaan</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="lokasi_proyek" value="Lokasi / Wilayah" />
                        <x-text-input id="lokasi_proyek" name="lokasi_proyek" type="text" class="mt-1 block w-full" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="deskripsi" value="Deskripsi Lengkap" />
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="lampiran_berkas" value="Lampiran Pendukung (Foto/PDF)" />
                        <input id="lampiran_berkas" name="lampiran_berkas" type="file" class="mt-1 block w-full">
                    </div>

                    <x-primary-button>Kirim Usulan</x-primary-button>
                    <a href="{{ route('usulans.index') }}" class="ms-3 text-gray-600 hover:underline">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>