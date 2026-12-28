@extends('adminlte::page', ['title' => 'Detail Keluhan - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">Detail Keluhan</h1>
@endsection

@section('content')
    <x-adminlte-card title="Keluhan">
        <dl class="row mb-4">
            <dt class="col-sm-3">Tanggal</dt>
            <dd class="col-sm-9">{{ $complaint->created_at?->format('d/m/Y') ?? '-' }}</dd>
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">@include('complaints.status')</dd>
            <dt class="col-sm-3">Lokasi</dt>
            <dd class="col-sm-9">{{ $complaint->room?->number ?? $complaint->facility?->name ?? 'Belum dicatat' }}</dd>
            <dt class="col-sm-3">Isi keluhan</dt>
            <dd class="col-sm-9 text-break">{!! nl2br(e($complaint->description)) !!}</dd>
        </dl>

        <a class="btn btn-outline-secondary" href="{{ route('penghuni.complaints.index') }}">Kembali</a>
    </x-adminlte-card>

    @include('complaints.followups')
@endsection
