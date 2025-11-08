<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Penilaian;

class PengumpulanTugasController extends Controller
{
    public function kirim(Request $request)
    {
        $request->validate([
            'jawaban' => 'required|string',
            'modul_id' => 'required|integer|exists:modul,id',
            'tugas_id' => 'required|integer|exists:tugas,id',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User belum login.'
            ], 401);
        }

        // Cek apakah user sudah mengirimkan jawaban untuk tugas dan modul ini
        $sudahMengirim = Penilaian::where('nis', $user->nis)
            ->where('modul_id', $request->modul_id)
            ->where('tugas_id', $request->tugas_id)
            ->exists();

        if ($sudahMengirim) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu sudah mengumpulkan tugas ini sebelumnya.'
            ], 409);
        }

        try {
            Penilaian::create([
                'nis' => $user->nis,
                'nama' => $user->nama,
                'jurusan' => $user->jurusan,
                'modul_id' => $request->modul_id,
                'tugas_id' => $request->tugas_id,
                'jawaban' => $request->jawaban,
                'status' => 'Belum Dikoreksi',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil dikumpulkan.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data.',
                'error' => $e->getMessage(), 
            ], 500);
        }

    }


    public function pengumpulantugas()
    {
        $user = auth()->user();
        return view('user.pengumpulantugas', compact('user'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'nullable|numeric',
            'status' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $penilaian = Penilaian::findOrFail($id);

        $penilaian->nilai = $request->has('nilai') ? $request->nilai : null;
        $penilaian->status = $request->status;
        $penilaian->catatan = $request->has('catatan') ? $request->catatan : null;

        $penilaian->save();

        return redirect()->back()->with('success', 'Penilaian berhasil diperbarui.');
    }
}
