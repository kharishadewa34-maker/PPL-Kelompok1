@php
    $title = $facility ? 'Edit Fasilitas' : 'Tambah Fasilitas';
@endphp

@extends('adminlte::page', ['title' => $title.' - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">{{ $title }}</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 col-xl-6">
            <x-adminlte-card>
                <form method="POST" action="{{ $facility ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}">
                    @csrf
                    @if ($facility)
                        @method('PATCH')
                    @endif

                    <x-adminlte-input name="name" label="Nama fasilitas" :value="$facility?->name" maxlength="150" required />
                    <x-adminlte-textarea name="description" label="Deskripsi" rows="4" maxlength="1000">{{ $facility?->description }}</x-adminlte-textarea>

                    <div class="d-flex gap-2">
                        <x-adminlte-button type="submit" theme="primary" label="Simpan" />
                        <a class="btn btn-outline-secondary" href="{{ route('admin.facilities.index') }}">Batal</a>
                    </div>
                </form>
            </x-adminlte-card>
        </div>
    </div>
@endsection
