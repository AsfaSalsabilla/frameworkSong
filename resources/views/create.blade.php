<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Lagu</h1>
    <form action="{{ route('songs.store') }}" method="POST">
    @csrf
    <input type="text" name="judul" placeholder="Judul"><br>
    <input type="text" name="pencipta" placeholder="Pencipta"><br>
    <input type="text" name="gendre" placeholder="Gendre"><br>
    <button type="submit">Simpan</button>
</form>

</body>
</html>