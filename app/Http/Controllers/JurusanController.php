<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jurusan;

class JurusanController extends Controller
{
    // Tampilkan daftar jurusan
    public function index()
{
    $user     = auth()->user();         // ambil data user yang login
    $jurusans = Jurusan::orderBy('id')->get();

    return view('admin.jurusan', compact('user', 'jurusans'));
}


    // Simpan jurusan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusan,nama_jurusan'
        ]);

        Jurusan::create([
            'nama_jurusan' => $request->nama_jurusan
        ]);

        return redirect()->route('admin.jurusan.index')
                         ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    // Update jurusan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusan,nama_jurusan,'.$id
        ]);

        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update([
            'nama_jurusan' => $request->nama_jurusan
        ]);

        return redirect()->route('admin.jurusan.index')
                         ->with('success', 'Jurusan berhasil diubah.');
    }

    // Hapus jurusan
    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')
                         ->with('success', 'Jurusan berhasil dihapus.');
    }
}
