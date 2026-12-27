@extends('adminlte::page', ['title' => 'Tagihan Saya - SIM Kos'])

@section('content_header')
    <h1 class="h3">Tagihan Saya</h1>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    <x-adminlte-card title="Daftar Tagihan" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" aria-label="Daftar tagihan bulanan">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="px-3">Kamar</th>
                        <th scope="col" class="px-3">Periode</th>
                        <th scope="col" class="px-3 text-end">Jumlah tagihan</th>
                        <th scope="col" class="px-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bills as $bill)
                        <tr>
                            <th scope="row" class="px-3">{{ $bill->lease->room->number }}</th>
                            <td class="px-3"><a href="{{ route('penghuni.bills.show', $bill) }}">{{ $bill->period->locale('id')->translatedFormat('F Y') }}</a></td>
                            <td class="px-3 text-end text-nowrap">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                            <td class="px-3">
                                @if ($bill->status === 'lunas')
                                    <span class="badge text-bg-success">Lunas</span>
                                @elseif ($bill->payment?->confirmed_at)
                                    <span class="badge text-bg-warning">Belum Lunas</span>
                                @elseif ($bill->payment)
                                    <span class="badge text-bg-warning">Menunggu Verifikasi</span>
                                @else
                                    <span class="badge text-bg-warning">Belum Lunas</span>
                                    <a class="btn btn-sm btn-outline-primary ms-1" href="{{ route('penghuni.payments.create', $bill) }}">Ajukan pembayaran</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-body-secondary">Belum ada data tagihan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bills->hasPages())
            <nav aria-label="Halaman daftar tagihan" class="p-3">
                <ul class="pagination pagination-sm mb-0">
                    @if ($bills->previousPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $bills->previousPageUrl() }}">Sebelumnya</a></li>
                    @endif
                    @if ($bills->nextPageUrl())
                        <li class="page-item"><a class="page-link" href="{{ $bills->nextPageUrl() }}">Berikutnya</a></li>
                    @endif
                </ul>
            </nav>
        @endif
    </x-adminlte-card>
@endsection
