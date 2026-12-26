@extends('adminlte::page', ['title' => 'Kamar - SIM Kos'])

@section('content_header')
    <div class="d-flex align-items-center justify-content-between gap-2">
        <h1 class="h3 mb-0">Kamar</h1>
        <a class="btn btn-primary" href="{{ route('admin.rooms.create') }}">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Kamar
        </a>
    </div>
@endsection

@section('content')
    @error('delete')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    <x-adminlte-card title="Daftar Kamar" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Daftar kamar kos">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="px-3">Nomor kamar</th>
                        <th scope="col" class="px-3 text-end">Tarif bulanan</th>
                        <th scope="col" class="px-3">Status</th>
                        <th scope="col" class="px-3 text-end ">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <th scope="row" class="px-3 fw-semibold">{{ $room->number }}</th>
                            <td class="px-3 text-end text-nowrap">Rp {{ number_format($room->monthly_rate, 0, ',', '.') }}</td>
                            <td class="px-3">
                                @if ($room->has_active_lease)
                                    <span class="badge text-bg-warning">Terisi</span>
                                @elseif ($room->is_available)
                                    <span class="badge text-bg-success">Tersedia</span>
                                @else
                                    <span class="badge text-bg-secondary">Tidak tersedia</span>
                                @endif
                            </td>
                            <td class="px-3 text-end ">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.rooms.edit', $room) }}" aria-label="Edit kamar {{ $room->number }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-body-secondary">Belum ada data kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rooms->hasPages())
            <nav aria-label="Halaman daftar kamar" class="p-3">
                <ul class="pagination pagination-sm mb-0">
                    @if ($rooms->previousPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $rooms->previousPageUrl() }}">Sebelumnya</a></li>
                    @endif
                    @if ($rooms->nextPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $rooms->nextPageUrl() }}">Berikutnya</a></li>
                    @endif
                </ul>
            </nav>
        @endif
    </x-adminlte-card>
@endsection
