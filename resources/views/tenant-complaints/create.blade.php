@extends('adminlte::page', ['title' => 'Ajukan Keluhan - SIM Kos'])

@section('content_header')
    <h1 class="h3 mb-0">Ajukan Keluhan</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 col-xl-6">
            <x-adminlte-card>
                <form method="POST" action="{{ route('penghuni.complaints.store') }}">
                    @csrf

                    <x-adminlte-textarea name="description" label="Isi keluhan" rows="5" maxlength="2000" placeholder="Jelaskan keluhan terkait kamar atau fasilitas kos." required />

                    <div class="d-flex gap-2">
                        <x-adminlte-button type="submit" theme="primary" label="Ajukan" />
                        <a class="btn btn-outline-secondary" href="{{ route('penghuni.complaints.index') }}">Batal</a>
                    </div>
                </form>
            </x-adminlte-card>
        </div>
    </div>
@endsection
