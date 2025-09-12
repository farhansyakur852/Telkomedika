<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;
use App\Helpers\LogAktivitas;


class AntrianController extends Controller
{
    public function index()
    {
        $antrians = \App\Models\Antrian::orderBy('created_at', 'desc')->get();
        return view('antrianstaff', compact('antrians'));
    }

    public function update(Request $request, $id)
    {
        $antrian = \App\Models\Antrian::findOrFail($id);
        $antrian->status = $request->status;
        $antrian->save();
        LogAktivitas::catat('Memperbarui status antrian ');
        return redirect()->route('staff.antrian')->with('success', 'Status berhasil diperbarui.');
    }


    // Menampilkan form untuk pasien
    public function form()
    {
        return view('antrian.form');
    }

    // Menyimpan antrian baru
    public function ambilNomor(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
        ]);

        $last = Antrian::orderBy('nomor_antrian', 'desc')->first();
        $next = $last ? $last->nomor_antrian + 1 : 1;

        Antrian::create([
            'nama' => $request->nama,
            'nomor_antrian' => $next,
            'status' => 'menunggu'
        ]);

        return redirect()->route('form')->with('success', 'Nomor antrian Anda: ' . $next);
    }

    // Halaman untuk staf melihat daftar antrian
    public function halamanStaff()
    {
        $antrian = Antrian::orderBy('nomor_antrian')->get();
        LogAktivitas::catat('Staff melihat antrian pasien ');
        return view('staff.antrian', compact('antrian'));
    }

    // Staff memanggil antrian
    public function panggil($id)
    {
        $item = Antrian::findOrFail($id);
        $item->status = 'dipanggil';
        $item->save();
        LogAktivitas::catat('Staff memanggil pasien ');
        return redirect()->route('staff.antrian')->with('success', 'Pasien sudah dipanggil.');
    }

    public function formCek()
    {
        return view('antrian.cek');
    }

    public function cekStatus(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
        ]);

        // Ambil antrian terbaru berdasarkan nama
        $data = \App\Models\Antrian::where('nama', 'like', '%' . $request->nama . '%')
            ->latest('created_at')
            ->first();

        return view('antrian.cek', ['data' => $data]);
    }
}
