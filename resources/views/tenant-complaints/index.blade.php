@extends('adminlte::page', ['title' => 'Keluhan Saya - SIM Kos'])

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <h1 class="h3 mb-0">Keluhan Saya</h1>
        <a class="btn btn-primary" href="{{ route('penghuni.complaints.create') }}">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Ajukan Keluhan
        </a>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <x-adminlte-card title="Riwayat Keluhan" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Riwayat keluhan saya">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="px-3 w-50">Keluhan</th>
                        <th scope="col" class="px-3">Tanggal</th>
                        <th scope="col" class="px-3">Status</th>
                        <th scope="col" class="px-3 text-end ">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $complaint)
                        <tr>
                            <td class="px-3 text-break">{{ Str::limit($complaint->description, 120) }}</td>
                            <td class="px-3 text-nowrap">{{ $complaint->created_at?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-3">@include('complaints.status')</td>
                            <td class="px-3 text-end ">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('penghuni.complaints.show', $complaint) }}">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-body-secondary">Belum ada keluhan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($complaints->hasPages())
            <nav aria-label="Halaman riwayat keluhan" class="p-3">
                <ul class="pagination pagination-sm mb-0">
                    @if ($complaints->previousPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $complaints->previousPageUrl() }}">Sebelumnya</a></li>
                    @endif
                    @if ($complaints->nextPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $complaints->nextPageUrl() }}">Berikutnya</a></li>
                    @endif
                </ul>
            </nav>
        @endif
    </x-adminlte-card>
@endsection
