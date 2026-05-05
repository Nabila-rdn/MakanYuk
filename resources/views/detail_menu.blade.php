<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} - MakanYuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .detail-img {
            max-height: 500px;
            object-fit: cover;
            border-radius: 15px;
        }
        .transition {
            transition: all 0.3s ease;
        }
        .card-custom {
            border-radius: 20px;
            border: none;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-light bg-white shadow-sm mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="{{ route('menu.index') }}">← MakanYuk</a>
        </div>
    </nav>

    <div class="container">
        <div class="row g-5">
            <!-- Kolom Foto -->
            <div class="col-md-6">
                @if($produk->foto)
                    <img src="{{ asset('storage/produk/' . $produk->foto) }}" class="img-fluid detail-img shadow w-100" alt="{{ $produk->nama_produk }}">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center detail-img w-100">
                        <span>No Image Available</span>
                    </div>
                @endif
            </div>

            <!-- Kolom Info -->
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('menu.index') }}">Menu</a></li>
                        <li class="breadcrumb-item active">{{ $produk->kategori->nama_kategori }}</li>
                    </ol>
                </nav>

                <h1 class="display-5 fw-bold">{{ $produk->nama_produk }}</h1>

                <!-- Display Harga Total -->
                <h2 class="text-success mb-4 fw-bold" id="displayHargaTotal">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </h2>

                <div class="bg-white p-4 rounded-4 shadow-sm mb-4 card-custom">
                    <h5 class="fw-bold mb-3 text-dark">Kustomisasi Pesanan:</h5>

                    <!-- Pilihan Ukuran -->
                    <div class="mb-3">
                        <label class="fw-bold small text-muted">PILIH UKURAN:</label>
                        <select class="form-select rounded-pill border-success mt-1" id="pilihUkuran">
                            <option value="0" data-nama="Reguler">Reguler (Default)</option>
                            @foreach($produk->ukurans as $u)
                                <option value="{{ $u->tambahan_harga }}" data-nama="{{ $u->nama_ukuran }}">
                                    {{ $u->nama_ukuran }} (+Rp {{ number_format($u->tambahan_harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pilihan Topping -->
                    <div class="mb-3">
                        <label class="fw-bold small text-muted">TAMBAHAN TOPPING:</label>
                        <div class="mt-1">
                            @forelse($produk->opsis as $o)
                                <div class="form-check">
                                    <input class="form-check-input check-topping" type="checkbox" value="{{ $o->harga_opsi }}" data-nama="{{ $o->nama_opsi }}">
                                    <label class="form-check-label">{{ $o->nama_opsi }} (+Rp {{ number_format($o->harga_opsi, 0, ',', '.') }})</label>
                                </div>
                            @empty
                                <p class="text-muted small">Tidak ada topping tambahan.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Pilihan Lokasi / Ongkir -->
                    <div class="mb-4 pt-3 border-top">
                        <label class="fw-bold small text-muted text-uppercase">Lokasi Pengiriman:</label>
                        <select class="form-select rounded-pill border-success mt-1 shadow-sm" id="pilihArea">
                            <option value="0" data-nama="Ambil Sendiri">Ambil Sendiri (Rp 0)</option>
                            @foreach(\App\Models\AreaPengiriman::where('is_aktif', true)->get() as $area)
                                <option value="{{ $area->ongkir }}" data-nama="{{ $area->nama_area }}">
                                    {{ $area->nama_area }} (+Rp {{ number_format($area->ongkir, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr>
                    <h5 class="fw-bold text-dark">Deskripsi:</h5>
                    <p class="text-muted leading-relaxed">{{ $produk->deskripsi }}</p>
                </div>

                <div class="d-grid">
                    <a href="#" id="btnPesan" target="_blank" class="btn btn-success btn-lg rounded-pill fw-bold py-3 shadow transition">
                        Pesan Lewat WhatsApp Sekarang
                    </a>
                </div>
                <p class="text-center text-muted mt-3 small">*Pembayaran bisa melalui COD atau Transfer Bank</p>
            </div>
        </div>
    </div>

    <footer class="py-5 mt-5 text-center text-muted border-top bg-white">
        &copy; 2026 MakanYuk - Mahasiswa Unila nih bos ❤️
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const hargaAsli = {{ $produk->harga }};
        const namaProduk = "{{ $produk->nama_produk }}";
        const displayHarga = document.getElementById('displayHargaTotal');
        const btnPesan = document.getElementById('btnPesan');

        function updateWhatsAppLink(totalHarga, ukuran, toppings, area, ongkir) {
            let nomorWA = "628123456789"; // Ganti dengan nomor WhatsApp kamu ya sayang
            let listToppings = toppings.length > 0 ? toppings.join(', ') : '-';

            let teks = `Halo MakanYuk! 🍴\nSaya mau pesan menu ini:\n\n` +
                       `*Menu:* ${namaProduk}\n` +
                       `*Ukuran:* ${ukuran}\n` +
                       `*Topping:* ${listToppings}\n` +
                       `*Lokasi:* ${area} (Ongkir: Rp ${ongkir.toLocaleString('id-ID')})\n\n` +
                       `*Total Harga:* Rp ${totalHarga.toLocaleString('id-ID')}\n\n` +
                       `Ditunggu konfirmasinya ya! ✨`;

            btnPesan.href = `https://wa.me/${nomorWA}?text=${encodeURIComponent(teks)}`;
        }

        function hitungTotal() {
            // Logic Ukuran
            let selectUkuran = document.getElementById('pilihUkuran');
            let tambahanUkuran = parseInt(selectUkuran.value);
            let namaUkuran = selectUkuran.options[selectUkuran.selectedIndex].getAttribute('data-nama');

            // Logic Ongkir
            let selectArea = document.getElementById('pilihArea');
            let ongkir = parseInt(selectArea.value);
            let namaArea = selectArea.options[selectArea.selectedIndex].getAttribute('data-nama');

            // Logic Topping
            let tambahanTopping = 0;
            let listTopping = [];
            document.querySelectorAll('.check-topping:checked').forEach(item => {
                tambahanTopping += parseInt(item.value);
                listTopping.push(item.getAttribute('data-nama'));
            });

            // Hitung Total Akhir
            let total = hargaAsli + tambahanUkuran + tambahanTopping + ongkir;
            displayHarga.innerText = 'Rp ' + total.toLocaleString('id-ID');

            // Update Link WA
            updateWhatsAppLink(total, namaUkuran, listTopping, namaArea, ongkir);
        }

        // Event Listeners
        document.getElementById('pilihUkuran').addEventListener('change', hitungTotal);
        document.getElementById('pilihArea').addEventListener('change', hitungTotal);
        document.querySelectorAll('.check-topping').forEach(el => el.addEventListener('change', hitungTotal));

        // Inisialisasi awal
        window.onload = hitungTotal;
    </script>
</body>
</html>
