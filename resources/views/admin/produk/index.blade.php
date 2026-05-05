<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Menu MakanYuk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Semua Produk</h3>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md text-xs font-bold uppercase hover:bg-gray-600 transition">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.produk.create') }}" class="bg-green-600 text-black px-4 py-2 rounded-md text-xs font-bold uppercase hover:bg-green-700 transition">
                            + Tambah Menu
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <!-- Tambah Header Foto di sini -->
                            <th class="border border-gray-200 px-4 py-2 text-left">Foto</th>
                            <th class="border border-gray-200 px-4 py-2 text-left">Nama Produk</th>
                            <th class="border border-gray-200 px-4 py-2 text-left">Kategori</th>
                            <th class="border border-gray-200 px-4 py-2 text-left">Harga</th>
                            <th class="border border-gray-200 px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produks as $p)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Bagian Foto (Pastikan di dalam looping ini) -->
                            <td class="border border-gray-200 px-4 py-2 text-center">
                                @if($p->foto)
                                    <img src="{{ asset('storage/produk/' . $p->foto) }}" alt="foto" class="w-16 h-16 object-cover rounded shadow-sm mx-auto">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center mx-auto">
                                        <span class="text-gray-400 text-[10px] italic text-center">No Photo</span>
                                    </div>
                                @endif
                            </td>

                            <td class="border border-gray-200 px-4 py-2">{{ $p->nama_produk }}</td>
                            <td class="border border-gray-200 px-4 py-2">{{ $p->kategori->nama_kategori }}</td>
                            <td class="border border-gray-200 px-4 py-2 font-semibold">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>

                            <td class="border border-gray-200 px-4 py-2 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.produk.edit', $p->id_produk) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-xs font-bold">Edit</a>
                                    <form action="{{ route('admin.produk.destroy', $p->id_produk) }}" method="POST" onsubmit="return confirm('Yakin mau hapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-bold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <!-- Colspan jadi 5 karena kita tambah kolom foto -->
                            <td colspan="5" class="text-center py-8 text-gray-500 italic">Belum ada menu.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
