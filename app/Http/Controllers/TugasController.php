<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;

class TugasController extends Controller
{
    public function store(Request $request, $modul_id)
    {
        $validated = $request->validate([
            'judul_tugas' => 'required|string|max:255',
            'deskripsi_tugas' => 'nullable|string',
        ]);

        $validated['modul_id'] = $modul_id; // set modul_id sesuai parameter URL

        Tugas::create($validated);

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        //
        $tugas = Tugas::where('id', $id)->first();
        return view('/edit', ['tugas' => $tugas]);
    }
    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->judul_tugas = $request->judul_tugas;
        $tugas->deskripsi_tugas = $request->deskripsi_tugas;
        // Field lainnya...
        $tugas->save();

        return redirect()->back()->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        $modul_id = $tugas->modul_id;

        $tugas->delete();

        return redirect()->route('admin.materi.show_admin', $modul_id)->with('success', 'Tugas berhasil dihapus.');
    }

}
