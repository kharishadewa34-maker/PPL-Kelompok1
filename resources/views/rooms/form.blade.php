@php
    $title = $room ? 'Edit Kamar' : 'Tambah Kamar';
@endphp

@extends('adminlte::page', ['title' => $title.' - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">{{ $title }}</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 col-xl-6">
            <x-adminlte-card>
                <form method="POST" action="{{ $room ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}">
                    @csrf
                    @if ($room)
                        @method('PATCH')
                    @endif

                    <x-adminlte-input name="number" label="Nomor kamar" :value="$room?->number" maxlength="30" required />
                    <x-adminlte-input name="monthly_rate" type="number" label="Tarif bulanan (Rp)" :value="$room?->monthly_rate" min="0" max="4294967295" step="1" required />
                    <x-adminlte-select name="is_available" label="Status ketersediaan manual" required>
                        @php($availability = (string) old('is_available', ($room?->is_available ?? true) ? 1 : 0))
                        <option value="1" @selected($availability === '1')>Tersedia</option>
                        <option value="0" @selected($availability === '0')>Tidak tersedia</option>
                    </x-adminlte-select>

                    <div class="d-flex gap-2">
                        <x-adminlte-button type="submit" theme="primary" label="Simpan" />
                        <a class="btn btn-outline-secondary" href="{{ route('admin.rooms.index') }}">Batal</a>
                    </div>
                </form>
            </x-adminlte-card>
        </div>
    </div>
@endsection
