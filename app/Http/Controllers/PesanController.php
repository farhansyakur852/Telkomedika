<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;
use App\Helpers\LogAktivitas;


class PesanController extends Controller
{
    public function index()
    {
        $pesans = Pesan::latest()->get();
        LogAktivitas::catat('Membuka halaman daftar pesan dari pasien');
        return view('pesanpasien', compact('pesans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email',
            'telepon' => 'nullable|string|max:20',
            'isi' => 'required|string',
        ]);

        Pesan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'isi' => $request->isi,
        ]);

        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
