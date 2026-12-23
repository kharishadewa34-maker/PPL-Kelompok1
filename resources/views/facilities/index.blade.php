@extends('adminlte::page', ['title' => 'Fasilitas - SIM Kos'])

@section('content_header')
    <div class="d-flex align-items-center justify-content-between gap-2">
        <h1 class="h3 mb-0">Fasilitas</h1>
        <a class="btn btn-primary" href="{{ route('admin.facilities.create') }}">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Fasilitas
        </a>
    </div>
@endsection

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    <x-adminlte-card title="Daftar Fasilitas" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Daftar fasilitas umum kos">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">Nama fasilitas</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col" class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facilities as $facility)
                        <tr>
                            <th scope="row" class="ps-3 fw-semibold">{{ $facility->name }}</th>
                            <td class="text-break">{{ $facility->description ?? '-' }}</td>
                            <td class="text-end pe-3">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.facilities.edit', $facility) }}" aria-label="Edit fasilitas {{ $facility->name }}">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-center text-body-secondary">Belum ada data fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($facilities->hasPages())
            <nav aria-label="Halaman daftar fasilitas" class="p-3">
                <ul class="pagination pagination-sm mb-0">
                    @if ($facilities->previousPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $facilities->previousPageUrl() }}">Sebelumnya</a></li>
                    @endif
                    @if ($facilities->nextPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $facilities->nextPageUrl() }}">Berikutnya</a></li>
                    @endif
                </ul>
            </nav>
        @endif
    </x-adminlte-card>
@endsection
