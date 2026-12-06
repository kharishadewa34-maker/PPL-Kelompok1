@extends('adminlte::auth.auth-master', ['authType' => 'login', 'title' => 'Masuk - SIM Kos'])

@section('auth_body')
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <x-adminlte-input name="email" type="email" label="Email" autocomplete="username" required />
        <x-adminlte-input name="password" type="password" label="Kata sandi" autocomplete="current-password" required />
        <x-adminlte-button type="submit" theme="primary" class="w-100" label="Masuk" />
    </form>
@endsection
