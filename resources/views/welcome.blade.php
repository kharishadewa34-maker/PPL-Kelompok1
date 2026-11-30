<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIM Kos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="container py-5">
        <h1>Sistem Informasi Manajemen Kos</h1>
        <p class="text-body-secondary">Proyek awal Kelompok 1</p>
        <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
    </main>
</body>
</html>
