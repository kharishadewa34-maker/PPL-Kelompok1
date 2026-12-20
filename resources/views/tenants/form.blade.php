@php
    $title = $tenant ? 'Edit Penghuni' : 'Tambah Penghuni';
@endphp

@extends('adminlte::page', ['title' => $title.' - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">{{ $title }}</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 col-xl-6">
            <x-adminlte-card>
                <form method="POST" action="{{ $tenant ? route('admin.tenants.update', $tenant) : route('admin.tenants.store') }}">
                    @csrf
                    @if ($tenant)
                        @method('PATCH')
                    @endif

                    <x-adminlte-input name="name" label="Nama penghuni" :value="$tenant?->name" maxlength="255" required />
                    <x-adminlte-input name="identity_number" label="Nomor identitas" :value="$tenant?->identity_number" maxlength="50" required />
                    <x-adminlte-input name="contact" label="Kontak (opsional)" :value="$tenant?->contact" maxlength="50" />

                    <div class="d-flex gap-2">
                        <x-adminlte-button type="submit" theme="primary" label="Simpan" />
                        <a class="btn btn-outline-secondary" href="{{ route('admin.tenants.index') }}">Batal</a>
                    </div>
                </form>
            </x-adminlte-card>
        </div>
    </div>
@endsection
