<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    /**
     * Menampilkan daftar lagu.
     */
    public function index()
    {
        $data = Song::all(); 
        return view('index', compact('data'));
    }

    /**
     * Form tambah lagu.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Simpan lagu baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'pencipta' => 'required|string|max:255',
            'gendre' => 'required|string|max:255',
        ]);

        Song::create($request->all());

        return redirect()->route('songs.index')
                         ->with('success', 'Lagu berhasil ditambahkan!');
    }

    /**
     * Form edit lagu.
     */
    public function edit($id)
    {
        $song = Song::findOrFail($id);
        return view('edit', compact('song'));
    }

    /**
     * Update data lagu.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'pencipta' => 'required|string|max:255',
            'gendre' => 'required|string|max:255',
        ]);

        $song = Song::findOrFail($id);
        $song->update($request->all());

        return redirect()->route('songs.index')
                         ->with('success', 'Lagu berhasil diperbarui!');
    }

    /**
     * Hapus lagu.
     */
    public function destroy($id)
    {
        $song = Song::findOrFail($id);
        $song->delete();

        return redirect()->route('songs.index')
                         ->with('success', 'Lagu berhasil dihapus!');
    }
}
