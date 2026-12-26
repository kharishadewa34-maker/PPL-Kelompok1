@extends('adminlte::page', ['title' => 'Masa Sewa - SIM Kos'])

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <h1 class="h3 mb-0">Masa Sewa</h1>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.tenants.index') }}">Kembali</a>
            <a class="btn btn-primary" href="{{ route('admin.tenants.leases.create', $tenant) }}">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Masa Sewa
            </a>
        </div>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <x-adminlte-card :title="$tenant->name" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Riwayat masa sewa">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="px-3">Kamar</th>
                        <th scope="col" class="px-3">Tanggal mulai</th>
                        <th scope="col" class="px-3">Tanggal akhir</th>
                        <th scope="col" class="px-3 text-end">Tarif bulanan</th>
                        <th scope="col" class="px-3">Status</th>
                        <th scope="col" class="px-3 text-end ">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leases as $lease)
                        <tr>
                            <th scope="row" class="px-3">{{ $lease->room->number }}</th>
                            <td class="px-3 text-nowrap">{{ $lease->starts_on->format('d/m/Y') }}</td>
                            <td class="px-3 text-nowrap">{{ $lease->ends_on->format('d/m/Y') }}</td>
                            <td class="px-3 text-end text-nowrap">Rp {{ number_format($lease->monthly_rate, 0, ',', '.') }}</td>
                            <td class="px-3">
                                @if ($lease->starts_on->isFuture() && ! $lease->starts_on->isToday())
                                    <span class="badge text-bg-info">Akan datang</span>
                                @elseif ($lease->ends_on->lt(today()))
                                    <span class="badge text-bg-secondary">Berakhir</span>
                                @else
                                    <span class="badge text-bg-success">Aktif</span>
                                @endif
                            </td>
                            <td class="px-3 text-end ">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.tenants.leases.edit', [$tenant, $lease]) }}">Edit</a>
                                @if (Route::has('admin.bills.create'))
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.bills.create', $lease) }}">Buat Tagihan</a>
                                @endif                                
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-body-secondary">Belum ada masa sewa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leases->hasPages())
            <nav aria-label="Halaman masa sewa" class="p-3">
                <ul class="pagination pagination-sm mb-0">
                    @if ($leases->previousPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $leases->previousPageUrl() }}">Sebelumnya</a></li>
                    @endif
                    @if ($leases->nextPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $leases->nextPageUrl() }}">Berikutnya</a></li>
                    @endif
                </ul>
            </nav>
        @endif
    </x-adminlte-card>
@endsection
