@extends('adminlte::page', ['title' => 'Keluhan - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">Keluhan</h1>
@endsection

@section('content')
    <x-adminlte-card title="Daftar Keluhan" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Daftar keluhan kos">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="px-3">Pelapor</th>
                        <th scope="col" class="px-3 w-50">Keluhan</th>
                        <th scope="col" class="px-3">Tanggal</th>
                        <th scope="col" class="px-3">Status</th>
                        <th scope="col" class="px-3 text-end ">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $complaint)
                        <tr>
                            <th scope="row" class="px-3 fw-semibold">{{ $complaint->reporter->name }}</th>
                            <td class="px-3">{{ $complaint->description }}</td>
                            <td class="px-3 text-nowrap">{{ $complaint->created_at?->format('d/m/Y') ?? '–' }}</td>
                            <td class="px-3">
                                @include('complaints.status')
                            </td>
                            <td class="px-3 text-end ">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.complaints.show', $complaint) }}">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-body-secondary">Belum ada keluhan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($complaints->hasPages())
            <nav aria-label="Halaman daftar keluhan" class="p-3">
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
