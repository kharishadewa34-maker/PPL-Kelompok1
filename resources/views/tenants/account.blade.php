@extends('adminlte::page', ['title' => 'Akun Penghuni - SIM Kos'])

@section('content_header')
    <h1 class="h3">Akun {{ $tenant->name }}</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-6">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            <x-adminlte-card>
                @if ($tenant->user)
                    <p class="mb-3">Email akun: {{ $tenant->user->email }}</p>
                @else
                    <form method="POST" action="{{ route('admin.tenants.account.store', $tenant) }}">
                        @csrf
                        <x-adminlte-input name="email" type="email" label="Email" :value="old('email')" maxlength="255" required />
                        <x-adminlte-input name="password" type="password" label="Kata sandi (minimal 12 karakter)" autocomplete="new-password" required />
                        <x-adminlte-input name="password_confirmation" type="password" label="Ulangi kata sandi" autocomplete="new-password" required />
                        <x-adminlte-button type="submit" theme="primary" label="Buat Akun" />
                    </form>
                @endif
                <a class="btn btn-outline-secondary mt-3" href="{{ route('admin.tenants.index') }}">Kembali</a>
            </x-adminlte-card>
        </div>
    </div>
@endsection
