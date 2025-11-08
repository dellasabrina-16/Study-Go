<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Modul;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Materi;
use App\Models\Penilaian;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;



class AdminController extends Controller
{
    public function ubahPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'newpassword' => 'required|string|min:6',
            'renewpassword' => 'required|string|same:newpassword',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Password saat ini salah.'
                ], 422);
            }
            return back()->with('error', 'Password saat ini salah.');
        }

        try {
            $user->password = Hash::make($request->newpassword);
            $user->save();

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Password berhasil diubah.'
                ]);
            }

            return back()->with('success', 'Password berhasil diubah.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan saat mengubah password.'
                ], 500);
            }

            return back()->with('error', 'Terjadi kesalahan saat mengubah password.');
        }
    }
    public function index()
    {
        $user = auth()->user();

        $totalSiswa = User::where('role', 'user')->count();
        $jumlahPerempuan = User::where('role', 'user')->where('jk', 'Perempuan')->count();
        $jumlahLaki = User::where('role', 'user')->where('jk', 'Laki-laki')->count();

        $data = Modul::select('jurusan', Modul::raw('count(*) as total'))
            ->groupBy('jurusan')
            ->get();

        $labels = $data->pluck('jurusan');
        $values = $data->pluck('total');

        $penilaian = Penilaian::whereRaw("LOWER(TRIM(status)) = 'belum dikoreksi'")
            ->orderBy('created_at', 'desc')
            ->get();

        $belum = Penilaian::where('status', 'Belum Dikoreksi')->count();
        $sudah = Penilaian::where('status', 'Sudah Dikoreksi')->count();
        return view('admin.dashboard', compact('user', 'totalSiswa', 'jumlahPerempuan', 'jumlahLaki', 'labels', 'values', 'penilaian', 'belum', 'sudah'));
    }
    public function modul()
    {
        $jurusan = Jurusan::all();
        $user = auth()->user();
        $moduls = Modul::all();
        return view('admin.modul', compact('moduls', 'user', 'jurusan'));
    }

    public function siswa()
    {
        $user = auth()->user();
        $siswas = User::where('role', 'user')->get();
        return view('admin.siswa', compact('siswas', 'user'));
    }

    public function profil()
    {
        $user = auth()->user();
        $jurusan = Jurusan::all();
        return view('admin.profil', compact('user', 'jurusan'));
    }


    public function penilaian()
    {
        $user = auth()->user();
        $penilaians = Penilaian::with('modul')->get();
        return view('admin.penilaian', compact('penilaians', 'user'));
    }

    public function materi($id)
    {
        $user = auth()->user();
        $modul = Modul::findOrFail($id);
        $jurusan = Jurusan::all();
        $materis = Materi::where('modul_id', $id)->get();

        return view('admin.materi', compact('modul', 'materis', 'user', 'jurusan'));
    }

    public function jurusan()
    {
        $user     = auth()->user();
        $jurusans = Jurusan::orderBy('id')->get();

        return view('admin.jurusan', compact('user', 'jurusans'));
    }


    public function edit(string $id)
    {
        //
        $users = User::where('id', $id)->first();
        return view('/edit', ['users' => $users]);
    }

    public function update(Request $request, $id)
    {
        $users = User::findOrFail($id);

        // Validasi data termasuk gambar (optional)
        $request->validate([
            'nama' => 'required|string|max:255',
            'jurusan' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|min:6',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'no_telpon' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
        ]);

        $users->nama = $request->nama;
        $users->jurusan = $request->jurusan;
        $users->no_telpon = $request->no_telpon;
        $users->instagram = $request->instagram;
        $users->twitter = $request->twitter;
        $users->linkedin = $request->linkedin;
        $users->facebook = $request->facebook;
        $users->email = $request->email;

        // Update password jika diisi
        if ($request->password) {
            $users->password = bcrypt($request->password);
        }

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($users->gambar && file_exists(storage_path('app/public/' . $users->gambar))) {
                unlink(storage_path('app/public/' . $users->gambar));
            }

            $file = $request->file('gambar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/foto_profil', $filename);
            $users->gambar = 'foto_profil/' . $filename;
        }

        $users->save();

        return response()->json(['success' => true, 'message' => 'Profil berhasil diperbarui.']);
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'user') {
            $user->delete();
        }

        return redirect()->route('admin.siswa')->with('success', 'Siswa berhasil dihapus.');
    }
}
