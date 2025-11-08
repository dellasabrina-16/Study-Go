<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Jurusan;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        $user = Auth::user();
        $jurusan = Jurusan::all();
        return view('register', compact('user', 'jurusan'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('email_terdaftar', true); // Tambahkan flag untuk SweetAlert
        }

        $user = new User;
        $user->nama = $request->nama;
        $user->nis = $request->nis;
        $user->jk = $request->jk;
        $user->jurusan = $request->jurusan;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'user';
        $user->save();

        return redirect('/login')->with('success', 'Akun berhasil dibuat!');
    }

    public function login(Request $request)
    {
        $data = $request->json()->all();

        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;

        // Cek apakah email terdaftar
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Email belum terdaftar.'
            ], 404);
        }

        // Jika email terdaftar, coba otentikasi password
        if (Auth::attempt(['email' => $email, 'password' => $password])) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            if (auth()->user()->role === 'admin') {
                return response()->json(['redirect' => route('admin.dashboard')]);
            } else {
                return response()->json(['redirect' => route('user.dashboard')]);
            }
        }

        // Jika password salah
        return response()->json([
            'message' => 'Password salah.'
        ], 401);
    }

    // public function logout(Request $request)
    // {
    //     Auth::logout();

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return redirect('/login')->with('logout_success', 'Anda berhasil logout.');
    // }
}
