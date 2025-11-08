<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Penilaian;
use App\Models\User;
use App\Models\Modul;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $moduls = Modul::all();
        return view('user.dashboard', compact('moduls', 'user'));
    }

    public function profil()
    {
        $user = Auth::user();
        $jurusan = Jurusan::all();
        return view('user.profil', compact('user', 'jurusan'));
    }

    public function modul()
    {
        $user = Auth::user();
        $moduls = Modul::all();
        return view('user.modul', compact('moduls', 'user'));
    }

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

    public function pengumpulantugas()
    {
        return view('user.pengumpulantugas');
    }
    public function materi()
    {
        return view('user.materi');
    }

    public function create()
    {
        $jurusans = Jurusan::all(); // Mengambil semua data jurusan
        return view('register', compact('jurusans'));
    }

    public function edit(string $id)
    {
        //
        $users = User::where('id', $id)->first();
        return view('/edit', ['users' => $users], compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $users = User::findOrFail($id);

        // Validasi data termasuk gambar (optional)
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:255',
            'jk' => 'required|string|max:255',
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
        $users->nis = $request->nis;
        $users->jk = $request->jk;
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

    public function destroy($id)
    {
        $users = User::findOrFail($id);

        $users->delete();

        return redirect()->route('admin.materi')->with('success', 'Materi berhasil dihapus.');
    }

    public function nilai_user()
    {
        $user = Auth::user();
        $user = auth()->user();

        $penilaians = Penilaian::with(['modul', 'tugas'])
            ->where('nama', $user->nama)
            ->get();

        return view('user.nilai', compact('penilaians', 'user'));
    }
}
