<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Menu: ' . $produk->nama_produk) }}
        </h2>
    </x-slot>

    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Form Utama -->
                <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- SISI KIRI: Info Dasar Produk -->
                        <div class="col-md-7 border-end">
                            <h5 class="fw-bold mb-4">Informasi Dasar</h5>

                            <!-- Kategori -->
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700">Kategori Menu</label>
                                <select name="id_kategori" class="border-gray-300 rounded-md shadow-sm w-full" required>
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->id_kategori }}" {{ $produk->id_kategori == $kat->id_kategori ? 'selected' : '' }}>
                                            {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Nama Produk -->
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700">Nama Produk</label>
                                <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" class="border-gray-300 rounded-md shadow-sm w-full" required>
                            </div>

                            <!-- Harga -->
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700">Harga Dasar (Rp)</label>
                                <input type="number" name="harga" value="{{ $produk->harga }}" class="border-gray-300 rounded-md shadow-sm w-full" required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700">Deskripsi</label>
                                <textarea name="deskripsi" class="border-gray-300 rounded-md shadow-sm w-full" rows="3" required>{{ $produk->deskripsi }}</textarea>
                            </div>
                        </div>

                        <!-- SISI KANAN: Manajemen Variasi -->
                        <div class="col-md-5">
                            <h5 class="fw-bold mb-4 ps-md-3">Tambah Variasi Baru</h5>

                            <div class="ps-md-3">
                                <!-- Tambah Ukuran -->
                                <div class="bg-light p-3 rounded mb-4">
                                    <label class="fw-bold text-sm mb-2">Tambah Ukuran</label>
                                    <div class="input-group mb-2">
                                        <input type="text" name="ukuran_baru" class="form-control text-sm" placeholder="Contoh: Jumbo">
                                        <input type="number" name="harga_ukuran" class="form-control text-sm" placeholder="+Harga">
                                    </div>
                                    <small class="text-muted text-xs">*Misal: Jumbo | 5000</small>
                                </div>

                                <!-- Tambah Topping -->
                                <div class="bg-light p-3 rounded mb-4">
                                    <label class="fw-bold text-sm mb-2">Tambah Topping</label>
                                    <div class="input-group mb-2">
                                        <input type="text" name="topping_baru" class="form-control text-sm" placeholder="Contoh: Keju">
                                        <input type="number" name="harga_topping" class="form-control text-sm" placeholder="+Harga">
                                    </div>
                                    <small class="text-muted text-xs">*Misal: Keju | 2000</small>
                                </div>

                                <!-- List Variasi yang Sudah Ada -->
                                <div class="mt-4">
                                    <p class="text-xs fw-bold text-gray-500 uppercase">Variasi Aktif saat ini:</p>
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        @foreach($produk->ukurans as $u)
                                            <span class="badge bg-primary rounded-pill">Size: {{ $u->nama_ukuran }} (+{{ $u->tambahan_harga }})</span>
                                        @endforeach
                                        @foreach($produk->opsis as $o)
                                            <span class="badge bg-info text-dark rounded-pill">Top: {{ $o->nama_opsi }} (+{{ $o->harga_opsi }})</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-10 gap-4 border-top pt-6">
                        <a href="{{ route('admin.produk.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                            Batal
                        </a>
                        <button type="submit" class="bg-yellow-500 text-black px-5 py-2 rounded-md font-bold text-xs uppercase hover:bg-yellow-600 transition shadow-sm">
                            Update Menu & Variasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
