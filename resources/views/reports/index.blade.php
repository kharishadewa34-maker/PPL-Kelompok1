@extends('adminlte::page', ['title' => 'Laporan Kos - SIM Kos'])

@section('content_header')
    <h1 class="h3">Laporan Kos</h1>
@endsection

@section('content')
    <x-adminlte-card title="Periode laporan">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
            <div class="col-sm-4">
                <label class="form-label" for="start">Tanggal mulai</label>
                <input class="form-control" type="date" id="start" name="start" value="{{ old('start', $start) }}" required>
                @error('start') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-4">
                <label class="form-label" for="end">Tanggal akhir</label>
                <input class="form-control" type="date" id="end" name="end" value="{{ old('end', $end) }}" required>
                @error('end') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-auto"><button class="btn btn-primary" type="submit">Tampilkan</button></div>
        </form>
        <p class="form-text mb-0">Tagihan dihitung berdasarkan bulan tagihan. Pembayaran dihitung berdasarkan tanggal verifikasi.</p>
    </x-adminlte-card>
    <section class="mt-4" aria-labelledby="report-summary">
        <h2 id="report-summary" class="h5 mb-1">Ringkasan Laporan</h2>
        <p class="text-body-secondary mb-3">
            Periode aktif <time datetime="{{ $start }}">{{ \Illuminate\Support\Carbon::parse($start)->locale('id')->translatedFormat('j F Y') }}</time>
            sampai <time datetime="{{ $end }}">{{ \Illuminate\Support\Carbon::parse($end)->locale('id')->translatedFormat('j F Y') }}</time>
        </p>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4">
            @foreach ($summary as $label => $count)
                <div class="col">
                    <x-adminlte-info-box :text="$label" icon="bi bi-bar-chart" theme="primary">
                        <span class="info-box-number">{{ $count }}</span>
                    </x-adminlte-info-box>
                </div>
            @endforeach
        </div>
    </section>
@endsection
