<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MakanYuk - Katalog Menu</title>

    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link Font Awesome untuk Ikon Keranjang -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .navbar-brand {
            font-weight: bold;
            color: #198754 !important;
        }
        .btn-order {
            background-color: #198754;
            color: white;
        }
        .btn-order:hover {
            background-color: #146c43;
            color: white;
        }
        .card {
            transition: transform 0.2s;
            border-radius: 15px;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .dropdown-menu {
            border-radius: 15px;
            padding: 10px;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
            border-radius: 10px;
        }
        /* Style badge keranjang */
        .cart-badge {
            font-size: 0.6rem;
            vertical-align: top;
            margin-left: -5px;
        }
    </style>
</head>
<body class="bg-light">


    <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm mb-5">
        <div class="container">
            <a class="navbar-brand fs-4" href="{{ route('menu.index') }}">MakanYuk</a>

            <div class="ms-auto d-flex align-items-center">
                <!-- Ikon Keranjang Belanja -->
                <a href="{{ route('cart.index') }}" class="text-success me-4 position-relative text-decoration-none">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    @if(session('cart') && count(session('cart')) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>

                @if (Route::has('login'))
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-success btn-sm px-4 rounded-pill dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                @if(optional(Auth::user()->profil)->foto)
                                    <img src="{{ asset('storage/profil/' . Auth::user()->profil->foto) }}" class="rounded-circle me-2" style="width: 25px; height: 25px; object-fit: cover;">
                                @endif
                                Halo, {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                <!-- Menu Khusus Admin -->
                                @if(Auth::user()->role == 'admin')
                                    <li><a class="dropdown-item py-2 fw-bold text-success" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.produk.index') }}">Kelola Produk</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"> Pengaturan Profil</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"> Dashboard User</a></li>
                                <li><a class="dropdown-item py-2" href="#form-reservasi"> Pesan Meja</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm px-4 rounded-pill me-2">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-success btn-sm px-4 rounded-pill shadow-sm">Daftar</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Notifikasi Sukses Tambah Keranjang -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-pill px-4 shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Menu Spesial Hari Ini</h2>
        </div>

        <!-- Search Bar -->
        <div class="row mb-4">
            <div class="col-md-6">
                <form action="{{ route('menu.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2 rounded-pill shadow-sm border-0 px-4"
                           placeholder="Cari makanan favoritmu..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">Cari</button>
                </form>
            </div>
        </div>

        <!-- Filter Kategori -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <a href="{{ route('menu.index') }}" class="btn {{ !request('category') ? 'btn-success' : 'btn-outline-success' }} rounded-pill px-4 shadow-sm">Semua</a>
                    @foreach($kategoris as $kat)
                        <a href="{{ route('menu.index', ['category' => $kat->id_kategori, 'search' => request('search')]) }}"
                           class="btn {{ request('category') == $kat->id_kategori ? 'btn-success' : 'btn-outline-success' }} rounded-pill px-4 shadow-sm">
                            {{ $kat->nama_kategori }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Grid Produk -->
        <div class="row">
            @forelse($produks as $p)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <a href="{{ route('menu.show', $p->id_produk) }}">
                            @if($p->foto)
                                <img src="{{ asset('storage/produk/' . $p->foto) }}" class="card-img-top" style="border-radius: 15px 15px 0 0;" alt="{{ $p->nama_produk }}">
                            @else
                                <div class="bg-light text-muted d-flex align-items-center justify-content-center card-img-top" style="border-radius: 15px 15px 0 0;">
                                    <span>Belum ada foto</span>
                                </div>
                            @endif
                        </a>

                        <div class="card-body">
                            <span class="badge bg-success bg-opacity-10 text-success mb-2 px-3">{{ $p->kategori->nama_kategori }}</span>
                            <h5 class="card-title fw-bold">{{ $p->nama_produk }}</h5>
                            <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit($p->deskripsi, 80) }}</p>
                        </div>

                        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center pb-3">
                            <span class="h5 text-success fw-bold mb-0">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                            <div class="btn-group">
                                <a href="{{ route('menu.show', $p->id_produk) }}" class="btn btn-outline-success btn-sm rounded-pill px-3 me-1">Detail</a>
                                <a href="{{ route('cart.add', $p->id_produk) }}" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                                    <i class="fas fa-plus me-1"></i> Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h4 class="text-muted">Menu belum ada nih.</h4>
                </div>
            @endforelse
        </div>
    </div>

    <div id="form-reservasi" class="container py-5 mt-5 bg-white rounded-4 shadow-sm border-0">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center mb-4">
                <h2 class="fw-bold text-success">Pesan Meja Favoritmu 🍽️</h2>
                <p class="text-muted">Mau makan bareng keluarga atau nongkrong asik? Amankan tempatmu sekarang juga!</p>
            </div>
            <div class="col-md-10">
                @auth
                    <form action="{{ route('reservasi.store') }}" method="POST" class="row g-3 p-4">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary">Tanggal Makan</label>
                            <input type="date" name="tanggal_reservasi" class="form-control rounded-pill border-0 bg-light px-4 py-2" required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary">Jam Kedatangan</label>
                            <input type="time" name="jam_reservasi" class="form-control rounded-pill border-0 bg-light px-4 py-2" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary">Jumlah Orang</label>
                            <input type="number" name="jumlah_orang" class="form-control rounded-pill border-0 bg-light px-4 py-2" placeholder="Contoh: 4" min="1" required>
                        </div>
                        <div class="col-12 mt-4">
                            <label class="form-label fw-bold text-secondary">Catatan Khusus (Opsional)</label>
                            <textarea name="catatan" class="form-control rounded-4 border-0 bg-light px-4" rows="3" placeholder="Misal: Meja pojok atau ada acara ultah..."></textarea>
                        </div>
                        <div class="col-12 text-center mt-5">
                            <button type="submit" class="btn btn-success rounded-pill px-5 py-2 shadow-sm fw-bold">Kirim Reservasi Sekarang</button>
                        </div>
                    </form>
                @else
                    <div class="text-center py-4 bg-light rounded-4">
                        <p class="text-muted mb-3">Wah, kamu harus login dulu nih sayang buat pesan meja.</p>
                        <a href="{{ route('login') }}" class="btn btn-success rounded-pill px-4 shadow-sm">Login Sekarang</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <footer class="py-4 mt-5 bg-white border-top text-center">
        <p class="text-muted mb-0">&copy; 2026 MakanYuk </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
