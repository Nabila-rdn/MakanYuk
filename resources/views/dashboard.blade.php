<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pesanan MakanYuk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="fw-bold mb-4 text-lg">Riwayat Pesanan Kamu</h3>

                @if($pesanan->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Bayar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Pesanan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <!-- Tambah Header Aksi -->
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($pesanan as $p)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap font-bold text-success">{{ $p->id_invoice }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($p->total_akhir, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                {{ $p->status_pesanan == 'selesai' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ ucfirst($p->status_pesanan) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $p->created_at->format('d M Y, H:i') }}
                                        </td>
                                        <!-- Tambah Tombol Detail -->
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('pesanan.detail', $p->id_pesanan) }}" class="text-blue-600 hover:text-blue-900 font-bold underline">
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-10">
                        <p class="text-gray-500">Kamu belum pernah pesan makanan nih, sayang. ☹️</p>
                        <a href="{{ route('menu.index') }}" class="text-success font-bold hover:underline">Cari makanan enak sekarang!</a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
