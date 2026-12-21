<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>
    <a href="/">Kembali</a>

    <form action="/mahasiswa" method="POST">
        @csrf
        <div>
            <label>NIM</label><br>
            <input type="text" name="nim" required>
        </div>
        <div>
            <label>Nama</label><br>
            <input type="text" name="nama" required>
        </div>
        <div>
            <label>Jurusan</label><br>
            <input type="text" name="jurusan" required>
        </div>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>