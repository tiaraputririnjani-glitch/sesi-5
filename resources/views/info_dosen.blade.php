<!DOCTYPE html>
<html lang="id">
<head>
    <title>Info Dosen</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        .card { border: 1px solid #ddd; padding: 15px; border-radius: 8px; width: 350px; margin-bottom: 20px; }
        h2 { color: #2c3e50; margin-top: 0; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Profil Dosen</h2>
        <p><strong>Nama:</strong> {{ $nama }}</p>
        <p><strong>Tahun Akademik:</strong> {{ $thn_akademik }}</p>
        <p><strong>Matakuliah:</strong> {{ $mata_kuliah }}</p>
    </div>

    <h3>Daftar Mahasiswa:</h3>
    <ul>
        @foreach($list_mhs as $mhs)
            <li>{{ $mhs }}</li>
        @endforeach
    </ul>
</body>
</html>