@extends('adminlte::page', ['title' => 'Riwayat Status - SIM Kos'])

@section('content_header')
    <h1 class="h3">Riwayat Status</h1>
    <p class="text-body-secondary mb-0">{{ $payment->bill->lease->tenant->name }} · {{ $payment->bill->period->locale('id')->translatedFormat('F Y') }}</p>
@endsection

@section('content')
    <x-adminlte-card title="Pembayaran">
        <ul class="list-group list-group-flush">
            @forelse ($paymentHistory as $entry)
                <li class="list-group-item">
                    <strong>{{ match ($entry->status_after) {
                        'terverifikasi' => 'Menunggu Verifikasi → Terverifikasi',
                        'diajukan' => 'Menunggu Verifikasi',
                        default => 'Catatan pemeriksaan',
                    } }}</strong>
                    <small class="text-body-secondary ms-2">{{ $entry->created_at }}</small>
                    @if ($entry->review_note)
                        <p class="text-break mb-0">{{ $entry->review_note }}</p>
                    @endif
                </li>
            @empty
                <li class="list-group-item text-body-secondary">Belum ada riwayat pembayaran.</li>
            @endforelse
        </ul>
        {{ $paymentHistory->links('pagination::simple-bootstrap-5') }}
    </x-adminlte-card>
    <x-adminlte-card title="Tagihan">
        <ul class="list-group list-group-flush">
            @forelse ($billHistory as $entry)
                <li class="list-group-item">
                    <strong>{{ $entry->status_after === 'lunas' ? 'Lunas' : 'Belum Lunas' }}</strong>
                    <small class="text-body-secondary ms-2">{{ $entry->created_at }}</small>
                </li>
            @empty
                <li class="list-group-item text-body-secondary">Belum ada riwayat tagihan.</li>
            @endforelse
        </ul>
        {{ $billHistory->links('pagination::simple-bootstrap-5') }}
    </x-adminlte-card>
    <a class="btn btn-outline-secondary" href="{{ route('admin.payments.index') }}">Kembali</a>
@endsection
