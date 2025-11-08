<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Method untuk menampilkan halaman dashboard
    public function index()
    {
        return view('user.dashboard'); // Pastikan ini sesuai dengan view yang kamu punya
    }
}