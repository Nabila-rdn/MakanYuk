<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - MakanYuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-white bg-white shadow-sm mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="{{ route('menu.index') }}">MakanYuk</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="fw-bold mb-4">Keranjang Belanja Kamu</h2>

        @if(count($cart) > 0)
            <div class="row">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0 @endphp
                                @foreach($cart as $id => $details)
                                    @php $total += $details['harga'] * $details['quantity'] @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('storage/produk/'.$details['foto']) }}" width="50" height="50" class="rounded-3 me-3" style="object-fit: cover;">
                                                <span class="fw-bold">{{ $details['nama_produk'] }}</span>
                                            </div>
                                        </td>
                                        <td>Rp {{ number_format($details['harga'], 0, ',', '.') }}</td>
                                        <td>{{ $details['quantity'] }}</td>
                                        <td>Rp {{ number_format($details['harga'] * $details['quantity'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Harga</span>
                            <span class="fw-bold text-success">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <!-- Form Checkout sesuai skema image_54bb04.png -->
                        <form action="{{ route('checkout.proses') }}" method="POST">
                            @csrf
                            <input type="hidden" name="subtotal" value="{{ $total }}">
                            <input type="hidden" name="total_item" value="{{ count($cart) }}">
                            <input type="hidden" name="metode_bayar" value="Transfer Bank">

                            @foreach($cart as $id => $details)
                                <input type="hidden" name="items[{{ $id }}][id_produk]" value="{{ $details['id_produk'] }}">
                                <input type="hidden" name="items[{{ $id }}][nama_produk]" value="{{ $details['nama_produk'] }}">
                                <input type="hidden" name="items[{{ $id }}][harga]" value="{{ $details['harga'] }}">
                                <input type="hidden" name="items[{{ $id }}][qty]" value="{{ $details['quantity'] }}">
                            @endforeach

                            <button type="submit" class="btn btn-success w-100 rounded-pill py-2 shadow-sm">
                                Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <h4 class="text-muted">Keranjangmu masih kosong nih!</h4>
                <a href="{{ route('menu.index') }}" class="btn btn-success rounded-pill px-4 mt-3">Cari Makan Yuk</a>
            </div>
        @endif
    </div>
</body>
</html>
