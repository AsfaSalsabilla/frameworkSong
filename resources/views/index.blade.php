<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html>
<head>
    <title>Daftar Lagu</title>
</head>
<body>
    <h1>Daftar Lagu</h1>
    <a href="{{ route('songs.create') }}">+ Tambah Lagu</a>
    <table border="1">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Pencipta</th>
                <th>Gendre</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $song)
            <tr>
                <td>{{ $song->judul }}</td>
                <td>{{ $song->pencipta }}</td>
                <td>{{ $song->gendre }}</td>
                <td>
                    <a href="{{ route('songs.edit', $song->id) }}">Edit</a>
                    <form action="{{ route('songs.destroy', $song->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

</body>
</html>