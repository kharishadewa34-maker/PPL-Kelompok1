@extends('adminlte::page', ['title' => 'Dashboard '.$title.' - SIM Kos'])

@section('content_header')
    <h1 class="h3">Dashboard {{ $title }}</h1>
@endsection

@section('content')
    @isset($summary)
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4">
            @foreach ($summary as $item)
                <div class="col">
                    <x-adminlte-info-box :text="$item['label']" :icon="$item['icon']" :theme="$item['theme']">
                        <span class="info-box-number">{{ $item['count'] }}</span>
                    </x-adminlte-info-box>
                </div>
            @endforeach
        </div>
    @endisset
@endsection
