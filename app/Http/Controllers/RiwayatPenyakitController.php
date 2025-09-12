<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPenyakit;
use App\Models\DataPasien; 
use Illuminate\Http\Request;
use App\Helpers\AESManual\AES256CBC; // Import kelas AES manual Anda
use App\Helpers\LogAktivitas;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\Auth; 

class RiwayatPenyakitController extends Controller
{
    /**
     * Mengambil kunci enkripsi 32-byte dari .env.
     * @return string
     * @throws \Exception Jika ENCRYPT_KEY tidak diatur atau panjangnya tidak sesuai.
     */
    private function getEncryptionKey(): string
    {
        $key = env('ENCRYPT_KEY');
        if (empty($key)) {
            throw new \Exception("ENCRYPT_KEY tidak diatur di file .env.");
        }
        if (strlen($key) !== 32) {
            throw new \Exception("ENCRYPT_KEY di .env harus 32 karakter (256 bit). Panjang saat ini: " . strlen($key));
        }
        return $key;
    }

    /**
     * Menampilkan daftar riwayat penyakit.
     */
    public function index()
    {
        $key = $this->getEncryptionKey();
        $riwayats = RiwayatPenyakit::orderBy('created_at', 'desc')->paginate(7);

        foreach ($riwayats as $riwayat) {
            try {
                $encryptedRiwayatValue = $riwayat->getOriginal('riwayat');
                // PANGGIL DECRYPT DENGAN HANYA DUA PARAMETER
                $riwayat->riwayat = AES256CBC::decrypt($encryptedRiwayatValue, $key); // <-- PERBAIKAN DI SINI
            } catch (\Throwable $th) {
                $riwayat->riwayat = 'DEKRIPSI_GAGAL: ' . $th->getMessage();
                Log::error("Dekripsi riwayat gagal untuk ID {$riwayat->id}: " . $th->getMessage());
            }

            try {
                $encryptedNikPasien = $riwayat->getOriginal('nik_pasien');
                // PANGGIL DECRYPT DENGAN HANYA DUA PARAMETER
                $riwayat->nik_pasien_plain = AES256CBC::decrypt($encryptedNikPasien, $key); // <-- PERBAIKAN DI SINI
            } catch (\Throwable $th) {
                $riwayat->nik_pasien_plain = 'DEKRIPSI_GAGAL_NIK';
                Log::error("Dekripsi NIK pasien di riwayat gagal untuk ID {$riwayat->id}: " . $th->getMessage());
            }
        }
        LogAktivitas::catat('Mengakses halaman daftar riwayat penyakit');

        return view('riwayat.index', compact('riwayats'));
    }

    /**
     * Menyimpan riwayat penyakit baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik_pasien' => 'required|string', 
            'riwayat' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $key = $this->getEncryptionKey();

        // Verifikasi NIK pasien terenkripsi ini ada di tabel DataPasien
        $pasienExists = DataPasien::where('nik', $request->nik_pasien)->exists();
        if (!$pasienExists) {
            return redirect()->back()->withErrors(['nik_pasien' => 'NIK Pasien tidak ditemukan atau format tidak valid.'])->withInput();
        }

        // Enkripsi konten riwayat penyakit. AES256CBC::encrypt akan otomatis generate IV & MAC.
        // PANGGIL ENCRYPT DENGAN HANYA DUA PARAMETER
        $encryptedRiwayat = AES256CBC::encrypt($request->riwayat, $key); // <-- PERBAIKAN DI SINI

        RiwayatPenyakit::create([
            'nik_pasien' => $request->nik_pasien, 
            'riwayat' => $encryptedRiwayat,
            'tanggal' => $request->tanggal,
            'ditambahkan_oleh' => Auth::id(), 
        ]);
        LogAktivitas::catat('Menambahkan riwayat penyakit');
        return redirect()->back()->with('success', 'Riwayat penyakit berhasil disimpan!');
    }

    /**
     * Menampilkan form edit untuk riwayat penyakit tertentu.
     */
    public function edit($id)
    {
        $key = $this->getEncryptionKey();
        $riwayat = RiwayatPenyakit::findOrFail($id);

        try {
            $encryptedRiwayatValue = $riwayat->getOriginal('riwayat');
            // PANGGIL DECRYPT DENGAN HANYA DUA PARAMETER
            $riwayat->riwayat = AES256CBC::decrypt($encryptedRiwayatValue, $key); // <-- PERBAIKAN DI SINI
        } catch (\Throwable $th) {
            $riwayat->riwayat = 'DEKRIPSI_GAGAL_EDIT: ' . $th->getMessage();
            Log::error("Dekripsi riwayat gagal di edit untuk ID {$riwayat->id}: " . $th->getMessage());
        }

        $riwayat->encrypted_nik_pasien = base64_encode($riwayat->getOriginal('nik_pasien'));
        LogAktivitas::catat('Mengakses form edit riwayat penyakit');
        return view('riwayat.edit', compact('riwayat'));
    }

    /**
     * Memperbarui riwayat penyakit di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'riwayat' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $key = $this->getEncryptionKey();
        $riwayat = RiwayatPenyakit::findOrFail($id);

        // Enkripsi riwayat yang diupdate. AES256CBC::encrypt akan otomatis generate IV & MAC baru.
        // PANGGIL ENCRYPT DENGAN HANYA DUA PARAMETER
        $riwayat->riwayat = AES256CBC::encrypt($request->riwayat, $key); // <-- PERBAIKAN DI SINI
        $riwayat->tanggal = $request->tanggal;
        $riwayat->save();
        LogAktivitas::catat('Mengupdate riwayat penyakit');
        return redirect()->route('riwayat.index')->with('success', 'Riwayat penyakit berhasil diupdate!');
    }

    /**
     * Menghapus riwayat penyakit dari database.
     */
    public function destroy($id)
    {
        $riwayat = RiwayatPenyakit::findOrFail($id);
        $riwayat->delete();
        LogAktivitas::catat('Menghapus riwayat penyakit');
        return redirect()->route('riwayat.index')->with('success', 'Riwayat penyakit berhasil dihapus!');
    }

    /**
     * Mengambil riwayat penyakit berdasarkan NIK pasien terenkripsi (via AJAX/API).
     * @param string $nikEncoded NIK pasien yang sudah di-encode Base64 dari URL (payload Base64 JSON)
     */
    public function getRiwayatPasien($nikEncoded) 
    {
        $key = $this->getEncryptionKey();
        
        $decodedNikFullPayload = base64_decode($nikEncoded); 

        $riwayats = RiwayatPenyakit::where('nik_pasien', $decodedNikFullPayload)
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($item) use ($key) { 
                try {
                    $encryptedRiwayatValue = $item->getOriginal('riwayat');
                    // PANGGIL DECRYPT DENGAN HANYA DUA PARAMETER
                    $decryptedRiwayat = AES256CBC::decrypt($encryptedRiwayatValue, $key); // <-- PERBAIKAN DI SINI
                } catch (\Throwable $th) {
                    $decryptedRiwayat = 'DEKRIPSI_GAGAL: ' . $th->getMessage();
                    Log::error("Dekripsi riwayat di getRiwayatPasien gagal untuk ID {$item->id}: " . $th->getMessage());
                }
                return [
                    'tanggal' => $item->tanggal,
                    'riwayat' => $decryptedRiwayat,
                ];
            });

        return response()->json($riwayats);
    }
}