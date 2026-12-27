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
                    <div class="mb-3">
                        <label class="form-label" for="room_id">Kamar</label>
                        <select class="form-select" name="room_id" id="room_id">
                            <option value="">Pilih kamar</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->number }}</option>
                            @endforeach
                        </select>
                        @error('room_id') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="facility_id">Fasilitas</label>
                        <select class="form-select" name="facility_id" id="facility_id">
                            <option value="">Pilih fasilitas</option>
                            @foreach ($facilities as $facility)
                                <option value="{{ $facility->id }}" @selected(old('facility_id') == $facility->id)>{{ $facility->name }}</option>
                            @endforeach
                        </select>
                        @error('facility_id') <div class="text-danger">{{ $message }}</div> @enderror
                        <p class="form-text">Pilih salah satu antara kamar dan fasilitas.</p>
                    </div>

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
