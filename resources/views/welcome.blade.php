@extends('adminlte::auth.auth-master', ['authType' => 'login', 'title' => 'SIM Kos'])

@section('auth_body')
    <h1 class="h5 text-center mb-3">Sistem Informasi Manajemen Kos</h1>
    <a class="btn btn-primary w-100" href="{{ route('login') }}">Masuk</a>
@endsection
