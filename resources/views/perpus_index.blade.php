<!DOCTYPE html>
<html lang="id">
<head>
    <title>Koleksi Perpustakaan</title>
</head>
<body>
    <h1>Daftar Koleksi Buku</h1>
    <ul>
        @foreach($buku as $jdl)
            <li>{{ $jdl }}</li>
        @endforeach
    </ul>
</body>
</html>