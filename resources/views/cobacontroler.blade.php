<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Belajar Blade Laravel</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
</head>
<body>

    <h1>Selamat Datang, {{ $namaMahasiswa }}!</h1>
    
    <p>Kamu sedang mengerjakan tugas: <strong>{{ $judulTugas }}</strong></p>
    <button class="btn btn-primary">Tombol Biru Keren Bootstrap</button>

</body>
</html>