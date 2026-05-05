<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Menu Baru - MakanYuk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- TAMBAHKAN ENCTYPE DI SINI SAYANG -->
                <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Tampilkan Error jika ada -->
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Kategori -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Kategori Menu</label>
                        <select name="id_kategori" class="border-gray-300 rounded-md shadow-sm w-full" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nama Produk -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Nama Produk</label>
                        <input type="text" name="nama_produk" class="border-gray-300 rounded-md shadow-sm w-full" required>
                    </div>

                    <!-- Harga -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Harga (Rp)</label>
                        <input type="number" name="harga" class="border-gray-300 rounded-md shadow-sm w-full" required>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Deskripsi</label>
                        <textarea name="deskripsi" class="border-gray-300 rounded-md shadow-sm w-full" rows="3" required></textarea>
                    </div>

                    <!-- Foto Produk (Dipindahkan ke atas tombol) -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Foto Produk</label>
                        <input type="file" name="foto" class="border-gray-300 rounded-md shadow-sm w-full" accept="image/*">
                         <p class="text-xs text-gray-500 mt-1">*Format: jpg, png, jpeg. Maks 2MB.</p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center justify-end mt-6 gap-4">
                        <a href="{{ route('admin.produk.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                            Batal
                        </a>
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md font-bold text-xs uppercase hover:bg-green-700 transition">
                            Simpan Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
