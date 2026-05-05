<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Reservasi Meja 📝</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pelanggan</th>
                                <th>Jadwal</th>
                                <th>Orang</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservasis as $res)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $res->user->name }}</div>
                                    <small class="text-muted">{{ $res->catatan ?? 'Tanpa catatan' }}</small>
                                </td>
                                <td>
                                    <div>{{ \Carbon\Carbon::parse($res->tanggal_reservasi)->format('d M Y') }}</div>
                                    <div class="text-success small fw-bold">{{ $res->jam_reservasi }}</div>
                                </td>
                                <td>{{ $res->jumlah_orang }} Orang</td>
                                <td>
                                    <span class="badge rounded-pill {{ $res->status == 'disetujui' ? 'bg-success' : ($res->status == 'dibatalkan' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                        {{ ucfirst($res->status) }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.reservasi.update', $res->id_reservasi) }}" method="POST" class="d-flex gap-1">
                                        @csrf @method('PATCH')
                                        <select name="status" class="form-select form-select-sm border-success" style="width: 120px;">
                                            <option value="pending" {{ $res->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="disetujui" {{ $res->status == 'disetujui' ? 'selected' : '' }}>Setujui</option>
                                            <option value="dibatalkan" {{ $res->status == 'dibatalkan' ? 'selected' : '' }}>Batalkan</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-success">Update</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
