<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kolaborasa - Ruang Inovasi Warga</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="mb-4 p-3 rounded bg-green-100 text-green-700">{{ session('success') }}</div>
                @endif

                <a href="{{ route('usulans.create') }}"
                    class="inline-block mb-6 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">+ Buat
                    Usulan Baru</a>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($usulans as $usulan)
                        <div class="border rounded-lg p-5 flex flex-col justify-between shadow-sm bg-gray-50">
                            <div>
                                <span
                                    class="text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded font-semibold">{{ $usulan->kategori }}</span>
                                <h3 class="font-bold text-lg mt-3">{{ $usulan->judul_usulan }}</h3>
                                <p class="text-sm text-gray-500 mt-1">Oleh: {{ $usulan->user->name }} | 📍
                                    {{ $usulan->lokasi_proyek }}</p>
                                <p class="text-sm text-gray-700 mt-3 line-clamp-3">{{ $usulan->deskripsi }}</p>
                            </div>

                            <div class="mt-5 pt-4 border-t flex items-center justify-between">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold
                                    @if ($usulan->status == 'Diajukan') bg-yellow-100 text-yellow-800 
                                    @elseif($usulan->status == 'Ditinjau') bg-blue-100 text-blue-800 
                                    @elseif($usulan->status == 'Disetujui') bg-green-100 text-green-800 
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $usulan->status }}
                                </span>
                                <div class="space-x-2 text-sm">
                                    <a href="{{ route('usulans.show', $usulan) }}"
                                        class="text-indigo-600 hover:underline">Detail</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-3 text-center text-gray-500 py-8">Belum ada usulan warga. Jadilah yang
                            pertama!</p>
                    @endforelse
                </div>

                <div class="mt-6">{{ $usulans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
