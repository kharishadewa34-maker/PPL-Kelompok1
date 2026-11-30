<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SIM Kos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
      <div class="w-100" style="max-width: 440px;">
        <header class="text-center mb-4">
            <h1 class="h4 fw-semibold mb-0">Sistem Informasi Manajemen Kos</h1>
        </header>
        <div class="bg-white border rounded-4 shadow-sm p-4 p-sm-5">
        <h2 class="h5 fw-semibold mb-4">Masuk ke akun</h2>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="username" required autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email') <div id="email-error" class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Kata sandi</label>
                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password') <div id="password-error" class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button class="btn btn-primary w-100 py-2 fw-semibold" type="submit">Masuk</button>
        </form>
        </div>
      </div>
    </main>
</body>
</html>
