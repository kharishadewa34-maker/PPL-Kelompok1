@extends('adminlte::page', ['title' => 'Data Penghuni - SIM Kos'])

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <h1 class="h3 mb-0">Data Penghuni</h1>
        <a class="btn btn-primary" href="{{ route('admin.tenants.create') }}">Tambah Penghuni</a>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <x-adminlte-card title="Daftar Penghuni" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Daftar penghuni kos">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">Nama</th>
                        <th scope="col">Kontak</th>
                        <th scope="col">Kamar aktif</th>
                        <th scope="col" class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tenants as $tenant)
                        <tr>
                            <th scope="row" class="ps-3 fw-semibold">{{ $tenant->name }}</th>
                            <td>{{ $tenant->contact ?? 'Belum dicatat' }}</td>
                            <td>{{ $tenant->leases->first()?->room->number ?? '-' }}</td>
                            <td class="text-end pe-3">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.tenants.edit', $tenant) }}" aria-label="Edit {{ $tenant->name }}">Edit</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.tenants.leases.index', $tenant) }}">Masa Sewa</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-body-secondary">Belum ada data penghuni.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tenants->hasPages())
            <nav aria-label="Halaman daftar penghuni" class="p-3">
                <ul class="pagination pagination-sm mb-0">
                    @if ($tenants->previousPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $tenants->previousPageUrl() }}">Sebelumnya</a></li>
                    @endif
                    @if ($tenants->nextPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $tenants->nextPageUrl() }}">Berikutnya</a></li>
                    @endif
                </ul>
            </nav>
        @endif
    </x-adminlte-card>
@endsection
