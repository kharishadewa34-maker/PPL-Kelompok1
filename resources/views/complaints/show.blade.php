@extends('adminlte::page', ['title' => 'Detail Keluhan - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">Detail Keluhan</h1>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @error('status')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <x-adminlte-card title="Keluhan">
        <dl class="row mb-4">
            <dt class="col-sm-3">Pelapor</dt>
            <dd class="col-sm-9">{{ $complaint->reporter->name }}</dd>
            <dt class="col-sm-3">Tanggal</dt>
            <dd class="col-sm-9">{{ $complaint->created_at?->format('d/m/Y') ?? '-' }}</dd>
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">@include('complaints.status')</dd>
            <dt class="col-sm-3">Isi keluhan</dt>
            <dd class="col-sm-9 text-break">{!! nl2br(e($complaint->description)) !!}</dd>
        </dl>

        <div class="d-flex flex-wrap gap-2">
            @if ($nextStatus)
                <form method="POST" action="{{ route('admin.complaints.status.update', $complaint) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $nextStatus }}">
                    <x-adminlte-button type="submit" theme="primary" :label="$nextStatus === 'diproses' ? 'Proses Keluhan' : 'Tandai Selesai'" />
                </form>
            @endif

            <a class="btn btn-outline-secondary" href="{{ route('admin.complaints.index') }}">Kembali</a>
        </div>
    </x-adminlte-card>
@endsection
