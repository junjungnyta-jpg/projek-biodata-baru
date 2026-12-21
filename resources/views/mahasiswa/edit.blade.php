<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h1>Edit Mahasiswa</h1>
    <a href="/">Kembali</a>

    <form action="/mahasiswa/update/{{ $mahasiswa->id }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>NIM</label><br>
            <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required>
        </div>
        <div>
            <label>Nama</label><br>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required>
        </div>
        <div>
            <label>Jurusan</label><br>
            <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" required>
        </div>
        <button type="submit">Update</button>
    </form>
</body>
</html>