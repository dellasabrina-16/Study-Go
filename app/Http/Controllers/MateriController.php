<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\Modul;

class MateriController extends Controller
{
    public function index($id)
    {
        $modul = Modul::findOrFail($id);
        return view('user.materi', compact('modul'));
    }


    public function open_materi(Request $request, $id)
    {
        $user = auth()->user();
        $modul = Modul::with(['materi', 'tugas'])->findOrFail($id);

        $materiId = $request->materi_id;
        $tugasId = $request->tugas_id;

        $materiTerpilih = null;
        $tugasTerpilih = null;

        if ($materiId) {
            $materiTerpilih = $modul->materi->where('id', $materiId)->first();
        } elseif ($tugasId) {
            $tugasTerpilih = $modul->tugas->where('id', $tugasId)->first();
        }

        return view('user.open-materi', [
            'modul' => $modul,
            'materiTerpilih' => $materiTerpilih,
            'tugasTerpilih' => $tugasTerpilih,
        ], compact('user'));
    }

    public function store(Request $request, $modul_id)
    {
        $validated = $request->validate([
            'judul_materi' => 'required|string|max:255',
            'url_video_youtube' => 'nullable|url|max:255',
            'durasi_materi' => 'nullable|string|max:50',
            'deskripsi_singkat' => 'nullable|string',
        ]);

        $validated['modul_id'] = $modul_id;

        Materi::create($validated);

        return redirect()->back()->with('success', 'Materi berhasil ditambahkan!');
    }
    public function edit(string $id)
    {
        $materi = Materi::where('id', $id)->first();
        return view('/edit', ['materi' => $materi]);
    }
    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);
        $materi->judul_materi = $request->judul_materi;
        $materi->url_video_youtube = $request->url_video_youtube;
        $materi->durasi_materi = $request->durasi_materi;
        $materi->deskripsi_singkat = $request->deskripsi_singkat;
        $materi->save();

        return redirect()->back()->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);
        $modul_id = $materi->modul_id;

        $materi->delete();

        return redirect()->route('admin.materi.show_admin', $modul_id)->with('success', 'Materi berhasil dihapus.');
    }

}
