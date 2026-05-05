<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Pesanan Masuk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice & Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($orders as $o)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-success">{{ $o->id_invoice }}</div>
                                <div class="text-xs text-gray-500">{{ $o->user->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">Rp {{ number_format($o->total_akhir, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full {{ $o->status_pesanan == 'selesai' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst($o->status_pesanan) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.orders.update', $o->id_pesanan) }}" method="POST" class="flex gap-2">
                                    @csrf @method('PATCH')
                                    <select name="status_pesanan" class="text-xs rounded-md border-gray-300">
                                        <option value="diproses" {{ $o->status_pesanan == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="dikirim" {{ $o->status_pesanan == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="selesai" {{ $o->status_pesanan == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="dibatalkan" {{ $o->status_pesanan == 'dibatalkan' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                    <button type="submit" class="bg-success text-white px-3 py-1 rounded-md text-xs">Update</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
