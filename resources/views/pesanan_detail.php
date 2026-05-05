<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pesanan: {{ $pesanan->id_invoice }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Info Status -->
                <div class="mb-6 pb-6 border-b border-gray-100 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-sm text-gray-500">Status Pembayaran</p>
                        <span class="font-bold text-success uppercase">{{ $pesanan->status_pembayaran }}</span>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Metode Pembayaran</p>
                        <p class="font-medium">{{ $pesanan->metode_pembayaran }}</p>
                    </div>
                </div>

                <!-- Daftar Item Belanjaan (Dari Tabel detail_pesanan) -->
                <h4 class="font-bold mb-4">Item yang Dipesan:</h4>
                <div class="space-y-4">
                    @foreach($pesanan->detail as $item)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                            <div class="flex items-center">
                                <img src="{{ asset('storage/produk/' . $item->produk->foto) }}" class="w-16 h-16 rounded-lg object-cover mr-4">
                                <div>
                                    <p class="font-bold">{{ $item->nama_produk }}</p>
                                    <p class="text-sm text-gray-500">{{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="font-bold text-success">Rp {{ number_format($item->jumlah * $item->harga_satuan, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- Total Akhir Sesuai Skema image_54bb04.png -->
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Subtotal</span>
                        <span>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Ongkos Kirim</span>
                        <span>Rp {{ number_format($pesanan->biaya_kirim, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-lg mt-4">
                        <span>Total Akhir</span>
                        <span class="text-success">Rp {{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-success flex items-center">
                        ← Kembali ke Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
