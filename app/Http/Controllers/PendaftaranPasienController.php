<?php

namespace App\Http\Controllers;

use App\Models\DataPasien;
use Illuminate\Http\Request;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogAktivitas;


class PendaftaranPasienController extends Controller
{
    private function getEncrypter()
    {
        $userKey = env('ENCRYPT_KEY', 'default_key_jika_tidak_ada');
        $key = $userKey; // 32-byte key untuk AES-256
        return new Encrypter($key, 'AES-256-CBC');
    }

    /**
     * Tampilkan form pendaftaran.
     */
    public function create()
    {
        return view('pendaftaran');
    }

    /** 
     * Simpan data pendaftaran ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'nik' => 'required|string|size:16|unique:data_pasien,nik',
            'nomor' => 'required|string|max:15',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'tanggal_riwayat' => 'nullable|date',

        ]);

        $encrypter = $this->getEncrypter();

        // Enkripsi data sensitif
        $encryptedNama = $encrypter->encrypt($request->nama);
        $encryptedNik = $encrypter->encrypt($request->nik);
        $encryptedNomor = $encrypter->encrypt($request->nomor);
        $encryptedAlamat = $encrypter->encrypt($request->alamat);
        $encryptedRiwayat = $encrypter->encrypt($request->riwayat ?? '');

        DataPasien::create([
            'nama' => $encryptedNama,
            'nik' => $encryptedNik,
            'nomor' => $encryptedNomor,
            'alamat' => $encryptedAlamat,
            'tanggal_lahir' => $request->tanggal_lahir,
            'riwayat' => $encryptedRiwayat
        ]);

        $riwayatTanggal = $request->tanggal_riwayat ?: date('Y-m-d');
        // Sebelum menyimpan riwayat penyakit
        if ($request->filled('riwayat')) {
            $encryptedRiwayat = $encrypter->encrypt($request->riwayat);

            // Gunakan nik terenkripsi yang baru saja disimpan, bukan $request->nik langsung
            \App\Models\RiwayatPenyakit::create([
                'nik_pasien' => $encryptedNik, // pakai nik terenkripsi
                'tanggal' => $riwayatTanggal,
                'riwayat' => $encryptedRiwayat,
            ]);
        }
        
        return redirect()->back()->with('success', 'Pendaftaran berhasil! Kami akan menghubungi Anda jika diperlukan.');
    }
}
