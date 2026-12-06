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
                        <th scope="col" class="ps-3">Pelapor</th>
                        <th scope="col" class="w-50">Keluhan</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $complaint)
                        <tr>
                            <th scope="row" class="ps-3 fw-semibold">{{ $complaint->reporter->name }}</th>
                            <td>{{ $complaint->description }}</td>
                            <td class="text-nowrap">{{ $complaint->created_at?->format('d/m/Y') ?? '–' }}</td>
                            <td>
                                @switch($complaint->status)
                                    @case('diajukan')
                                        <span class="badge text-bg-secondary">Diajukan</span>
                                        @break
                                    @case('diproses')
                                        <span class="badge text-bg-warning">Diproses</span>
                                        @break
                                    @case('selesai')
                                        <span class="badge text-bg-success">Selesai</span>
                                        @break
                                    @default
                                        <span class="badge text-bg-secondary">{{ $complaint->status }}</span>
                                @endswitch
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
