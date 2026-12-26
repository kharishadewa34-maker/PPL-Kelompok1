@extends('adminlte::page', ['title' => 'Detail Tagihan - SIM Kos'])

@section('content_header')
    <h1 class="h3">Detail Tagihan</h1>
@endsection

@section('content')
    <x-adminlte-card :title="$bill->period->locale('id')->translatedFormat('F Y')">
        <dl class="row">
            <dt class="col-sm-3">Kamar</dt><dd class="col-sm-9">{{ $bill->lease->room->number }}</dd>
            <dt class="col-sm-3">Jumlah tagihan</dt><dd class="col-sm-9">Rp {{ number_format($bill->amount, 0, ',', '.') }}</dd>
            <dt class="col-sm-3">Status tagihan</dt><dd class="col-sm-9">{{ $bill->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}</dd>
            @if ($bill->payment)
                <dt class="col-sm-3">Pembayaran</dt><dd class="col-sm-9">{{ $bill->payment->confirmed_at ? 'Terverifikasi' : 'Menunggu Verifikasi' }}</dd>
            @endif
        </dl>
        @if ($bill->status !== 'lunas' && ! $bill->payment)
            <a class="btn btn-primary" href="{{ route('penghuni.payments.create', $bill) }}">Ajukan pembayaran</a>
        @endif
        <a class="btn btn-outline-secondary" href="{{ route('penghuni.bills.index') }}">Kembali</a>
    </x-adminlte-card>
@endsection
