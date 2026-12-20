@php
    $title = $lease ? 'Edit Masa Sewa' : 'Tambah Masa Sewa';
    $selectedRoom = (string) old('room_id', $lease?->room_id);
@endphp

@extends('adminlte::page', ['title' => $title.' - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">{{ $title }}</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 col-xl-6">
            <x-adminlte-card :title="$tenant->name">
                <form method="POST" action="{{ $lease ? route('admin.tenants.leases.update', [$tenant, $lease]) : route('admin.tenants.leases.store', $tenant) }}">
                    @csrf
                    @if ($lease)
                        @method('PATCH')
                    @endif

                    <x-adminlte-select name="room_id" label="Kamar" required>
                        <option value="">Pilih kamar</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected($selectedRoom === (string) $room->id) @disabled(! $room->is_available && $lease?->room_id !== $room->id)>
                                {{ $room->number }} - Rp {{ number_format($room->monthly_rate, 0, ',', '.') }}{{ $room->is_available ? '' : ' (Tidak tersedia)' }}
                            </option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-input name="starts_on" label="Tanggal mulai" type="date" :value="$lease?->starts_on?->format('Y-m-d')" required />
                    <x-adminlte-input name="ends_on" label="Tanggal akhir" type="date" :value="$lease?->ends_on?->format('Y-m-d')" required />

                    <div class="d-flex gap-2">
                        <x-adminlte-button type="submit" theme="primary" label="Simpan" />
                        <a class="btn btn-outline-secondary" href="{{ route('admin.tenants.leases.index', $tenant) }}">Batal</a>
                    </div>
                </form>
            </x-adminlte-card>
        </div>
    </div>
@endsection
