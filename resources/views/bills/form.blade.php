@extends('adminlte::page', ['title' => 'Buat Tagihan - SIM Kos'])

@section('content_header')
    <h1 class="h3">Buat Tagihan</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <x-adminlte-card>
                <p>{{ $lease->tenant->name }} · Kamar {{ $lease->room->number }}</p>
                <p>{{ $lease->starts_on->format('d/m/Y') }} sampai {{ $lease->ends_on->format('d/m/Y') }}</p>
                <p>Tarif bulanan: Rp {{ number_format($lease->monthly_rate, 0, ',', '.') }}</p>
                <form method="POST" action="{{ route('admin.bills.store', $lease) }}">
                    @csrf
                    <x-adminlte-input name="period" label="Bulan tagihan" type="month" :value="old('period')" required />
                    <x-adminlte-button type="submit" theme="primary" label="Simpan Tagihan" />
                    <a class="btn btn-outline-secondary" href="{{ route('admin.tenants.leases.index', $lease->tenant) }}">Kembali</a>
                </form>
            </x-adminlte-card>
        </div>
    </div>
@endsection
