<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Laporan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                
                <div class="text-center mb-6">
                    <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Bukti" class="max-w-md mx-auto rounded-lg shadow">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Nama Pelapor</p>
                        <p class="font-semibold">{{ $laporan->nama_pelapor }} ({{ $laporan->no_hp }})</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status Penanganan</p>
                        <p class="font-semibold">{{ $laporan->status }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Lokasi</p>
                        <p class="font-semibold">{{ $laporan->lokasi }}, {{ $laporan->kecamatan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tinggi Air</p>
                        <p class="font-semibold">{{ $laporan->tinggi_air }} cm</p>
                    </div>
                </div>

                <div class="mt-4 border-t pt-4">
                    <p class="text-sm text-gray-500">Keterangan / Kronologi</p>
                    <p>{{ $laporan->keterangan ?? 'Tidak ada keterangan tambahan.' }}</p>
                </div>
                
                <div class="mt-4 border-t pt-4">
                    <p class="text-xs text-gray-400">Dilaporkan pada: {{ $laporan->created_at->format('d-m-Y H:i') }}</p>
                </div>

                <div class="pt-4 flex gap-3">
                    <a href="{{ route('laporans.edit', $laporan) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit Status</a>
                    <a href="{{ route('laporans.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>