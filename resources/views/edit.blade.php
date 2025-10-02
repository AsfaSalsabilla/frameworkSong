<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Lagu</h1>
    <form action="{{ route('songs.update', $song->id) }}" method="POST">
    @csrf @method('PUT')
    <input type="text" name="judul" value="{{ $song->judul }}"><br>
    <input type="text" name="pencipta" value="{{ $song->pencipta }}"><br>
    <input type="text" name="gendre" value="{{ $song->gendre }}"><br>
    <button type="submit">Update</button>
</form>

</body>
</html>