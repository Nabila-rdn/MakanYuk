<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin MakanYuk') }}
        </h2>
    </x-slot>

    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Baris Statistik Utama -->
            <div class="row mb-4">
                <!-- Card Total Produk -->
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm bg-success text-white">
                        <div class="card-body p-4">
                            <h5 class="card-title opacity-75">Total Menu Makanan</h5>
                            <h2 class="display-4 fw-bold">{{ $totalProduk }}</h2>
                            <p class="mb-0">Menu siap dijual di katalog</p>
                        </div>
                    </div>
                </div>

                <!-- Card Total Kategori -->
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm bg-primary text-white">
                        <div class="card-body p-4">
                            <h5 class="card-title opacity-75">Kategori Menu</h5>
                            <h2 class="display-4 fw-bold">{{ $totalKategori }}</h2>
                            <p class="mb-0">Kelompok menu MakanYuk</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Akses Cepat -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-4">
                <h5 class="fw-bold mb-3 text-dark">Akses Cepat</h5>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-success px-4 rounded-pill">
                        Kelola Semua Produk
                    </a>
                    <a href="{{ route('admin.kategori.create') }}" class="btn btn-outline-primary px-4 rounded-pill">
                        Tambah Kategori Baru
                    </a>
                    <a href="{{ route('menu.index') }}" target="_blank" class="btn btn-outline-secondary px-4 rounded-pill">
                        Lihat Katalog (Sisi Pembeli)
                    </a>
                <div class="card-body">
    <h5 class="fw-bold mb-3">Akses Cepat</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.produk.index') }}" class="btn btn-success rounded-pill px-4">Kelola Semua Produk</a>


        <a href="{{ route('admin.orders.index') }}" class="btn btn-warning rounded-pill px-4 shadow-sm text-dark">
             Kelola Pesanan Masuk
        </a>

        <a href="{{ route('admin.reservasi.index') }}" class="btn btn-info rounded-pill px-4 shadow-sm text-white">
             Cek Reservasi Meja
        </a>

        <a href="{{ route('admin.kategori.create') }}" class="btn btn-outline-primary rounded-pill px-4">Tambah Kategori Baru</a>
        <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Lihat Katalog (Sisi Pembeli)</a>
    </div>
</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-dark">Menu Terbaru</h4>
                    <a href="{{ route('admin.produk.index') }}" class="text-success text-decoration-none fw-bold">Lihat Semua →</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produkTerbaru as $pt)
                            <tr>
                                <td class="fw-bold">{{ $pt->nama_produk }}</td>
                                <td>
                                    <span class="badge rounded-pill bg-info text-dark px-3">
                                        {{ $pt->kategori->nama_kategori }}
                                    </span>
                                </td>
                                <td class="text-success fw-bold">
                                    Rp {{ number_format($pt->harga, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.produk.edit', $pt->id_produk) }}" class="btn btn-sm btn-outline-warning">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted italic">Belum ada menu yang ditambahkan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
