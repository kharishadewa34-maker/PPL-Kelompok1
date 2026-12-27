@extends('adminlte::page', ['title' => 'Ajukan Pembayaran - SIM Kos'])

@section('content_header')
    <h1 class="h3">Ajukan Pembayaran</h1>
@endsection

@section('content')
    <x-adminlte-card title="Tagihan {{ $bill->period->locale('id')->translatedFormat('F Y') }}">
        <p>Rp {{ number_format($bill->amount, 0, ',', '.') }}</p>
        <form method="POST" action="{{ route('penghuni.payments.store', $bill) }}" enctype="multipart/form-data">
            @csrf
            <label class="form-label" for="information">Informasi pembayaran</label>
            <textarea class="form-control" id="information" name="information" required maxlength="1000">{{ old('information') }}</textarea>
            @error('information') <div class="text-danger">{{ $message }}</div> @enderror
            <label class="form-label mt-3" for="proof">Bukti pembayaran (opsional)</label>
            <input class="form-control" type="file" id="proof" name="proof" accept=".pdf,.jpg,.jpeg,.png">
            @error('proof') <div class="text-danger">{{ $message }}</div> @enderror
            <p class="form-text">PDF, JPG, atau PNG. Maksimal 2 MB.</p>
            <button class="btn btn-primary" type="submit">Ajukan</button>
            <a class="btn btn-outline-secondary" href="{{ route('penghuni.bills.index') }}">Kembali</a>
        </form>
    </x-adminlte-card>
@endsection
