<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class HalamanUtamaController extends Controller
{
    public function index(Request $request)
    {
        $nama = $request->get('nama'); // Ganti parameter pencarian menjadi 'nama'
        $dokter = null;

        if ($nama) {
            // Cari dokter berdasarkan nama dan role 'dokter'
            $dokter = User::where('role', 'dokter')
                ->where('name', 'like', '%' . $nama . '%')
                ->first();
        }

        return view('halamanutama', compact('dokter', 'nama'));
    }
}
