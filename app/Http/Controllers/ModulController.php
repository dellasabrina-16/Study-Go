<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
use App\Models\Modul;

class ModulController extends Controller
{
    public function index()
    {
        return view('user.dashboard');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_modul' => 'required|string|max:255',
            'jurusan' => 'required|string|max:100',
            'level' => 'required|string|max:100',
            'deskripsi_modul' => 'required|string',
            'deadline' => 'nullable|date',
            'gambar' => 'nullable|image|max:2048',
        ]);

        try {
            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images'), $filename);
                $validated['gambar'] = 'images/' . $filename;
            }

            Modul::create($validated);
            return redirect()->route('admin.modul')->with('success', 'Modul berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->route('admin.modul')->with('error', 'Terjadi kesalahan saat membuat modul.');
        }
    }

    public function materi($id)
    {
        $user = auth()->user();
        $modul = Modul::findOrFail($id);
        return view('admin.materi', compact('modul', 'user'));
    }

    public function materi_user($id)
    {
        $user = auth()->user();
        $modul = Modul::findOrFail($id);
        return view('user.materi', compact('modul', 'user'));
    }

    public function show($id)
    {
        $jurusan = Jurusan::all();
        $user = auth()->user();

        $modul = Modul::with(['materi', 'tugas'])->findOrFail($id);
        return view('admin.materi', compact('modul', 'user', 'jurusan'));
    }

    public function edit(string $id)
    {
        //
        $modul = Modul::where('id', $id)->first();
        return view('/edit', ['modul' => $modul]);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
        $modul = Modul::findOrFail($id);

        $validated = $request->validate([
            'judul_modul' => 'required|string|max:255',
            'jurusan' => 'required|string|max:100',
            'level' => 'required|string|max:100',
            'deskripsi_modul' => 'required|string',
            'deadline' => 'required|date',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['gambar'] = 'images/' . $filename;
        } else {
            unset($validated['gambar']);
        }

        $modul->update($validated);

        return redirect()->route('admin.modul')->with('success', 'Data modul berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $modul = Modul::findOrFail($id);

        if ($modul->gambar && \Storage::exists('public/gambar/' . $modul->gambar)) {
            \Storage::delete('public/gambar/' . $modul->gambar);
        }

        $modul->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Modul berhasil dihapus.');
    }
}
