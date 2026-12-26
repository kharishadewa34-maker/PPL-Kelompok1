@extends('adminlte::page', ['title' => 'Data Penghuni - SIM Kos'])

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <h1 class="h3 mb-0">Data Penghuni</h1>
        <a class="btn btn-primary" href="{{ route('admin.tenants.create') }}">Tambah Penghuni</a>
    </div>
@endsection

@section('content')
    @error('delete')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <x-adminlte-card title="Daftar Penghuni" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Daftar penghuni kos">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="px-3">Nama</th>
                        <th scope="col" class="px-3">Kontak</th>
                        <th scope="col" class="px-3">Kamar aktif</th>
                        <th scope="col" class="px-3 text-end ">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tenants as $tenant)
                        <tr>
                            <th scope="row" class="px-3 fw-semibold">{{ $tenant->name }}</th>
                            <td class="px-3">{{ $tenant->contact ?? 'Belum dicatat' }}</td>
                            <td class="px-3">{{ $tenant->leases->first()?->room->number ?? '-' }}</td>
                            <td class="px-3 text-end ">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.tenants.edit', $tenant) }}" aria-label="Edit {{ $tenant->name }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.tenants.destroy', $tenant) }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.tenants.account.create', $tenant) }}">Akun</a>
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
