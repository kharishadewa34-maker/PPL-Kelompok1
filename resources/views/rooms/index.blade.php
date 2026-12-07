@extends('adminlte::page', ['title' => 'Kamar - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">Kamar</h1>
@endsection

@section('content')
    <x-adminlte-card title="Daftar Kamar" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Daftar kamar kos">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">Nomor kamar</th>
                        <th scope="col" class="text-end">Tarif bulanan</th>
                        <th scope="col" class="ps-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <th scope="row" class="ps-3 fw-semibold">{{ $room->number }}</th>
                            <td class="text-end text-nowrap">Rp {{ number_format($room->monthly_rate, 0, ',', '.') }}</td>
                            <td class="ps-3">
                                @if ($room->is_available)
                                    <span class="badge text-bg-success">Tersedia</span>
                                @else
                                    <span class="badge text-bg-secondary">Tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-center text-body-secondary">Belum ada data kamar.</td>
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
