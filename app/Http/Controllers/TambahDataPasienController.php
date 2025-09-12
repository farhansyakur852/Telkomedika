<?php

namespace App\Http\Controllers;

use App\Models\DataPasien;
use Illuminate\Http\Request;
use App\Helpers\AESManual\AES256CBC; // Import kelas AES manual Anda
use App\Helpers\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // Untuk menghasilkan IV acak
use Illuminate\Support\Facades\Log; // Untuk logging error

class TambahDataPasienController extends Controller
{
    /**
     * Mengambil kunci enkripsi 32-byte dari .env.
     * Pastikan ENCRYPT_KEY di .env adalah 32 karakter (256 bit).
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
     * Menampilkan daftar semua data pasien.
     */
    public function index()
    {
        $key = $this->getEncryptionKey();
        $data = DataPasien::orderBy('created_at', 'desc')->paginate(7);

        foreach ($data as $pasien) {
            $fieldsToDecrypt = ['nama', 'nik', 'nomor', 'alamat'];
            foreach ($fieldsToDecrypt as $field) {
                try {
                    $encryptedValue = $pasien->getOriginal($field); // Ambil nilai mentah dari DB
                    // AES256CBC::decrypt sekarang mengharapkan seluruh payload Base64 JSON
                    // Jadi, Anda TIDAK perlu lagi memecah $ivB64 dan $cipherB64 secara manual di sini.
                    $pasien->$field = AES256CBC::decrypt($encryptedValue, $key); // <-- PERBAIKAN DI SINI
                } catch (\Throwable $th) {
                    $pasien->$field = 'DEKRIPSI_GAGAL: ' . $th->getMessage();
                    Log::error("Dekripsi gagal untuk pasien ID {$pasien->id}, field {$field}: " . $th->getMessage());
                }
            }

            // --- PERHATIAN PENTING UNTUK RELASI FOREIGN KEY TERENKRIPSI ---
            $encryptedNikForQuery = $pasien->getOriginal('nik'); 
            
            $riwayats = \App\Models\RiwayatPenyakit::where('nik_pasien', $encryptedNikForQuery)->get();

            foreach ($riwayats as $r) {
                try {
                    $encryptedRiwayatValue = $r->getOriginal('riwayat');
                    // AES256CBC::decrypt sekarang mengharapkan seluruh payload Base64 JSON
                    // Jadi, Anda TIDAK perlu lagi memecah $ivB64_r dan $cipherB64_r secara manual di sini.
                    $r->riwayat = AES256CBC::decrypt($encryptedRiwayatValue, $key); // <-- PERBAIKAN DI SINI
                } catch (\Throwable $th) {
                    $r->riwayat = 'DEKRIPSI_GAGAL_RIWAYAT: ' . $th->getMessage();
                    Log::error("Dekripsi riwayat gagal untuk riwayat ID {$r->id}: " . $th->getMessage());
                }
            }
            $pasien->riwayat_list = $riwayats;
            $pasien->encrypted_nik_url = base64_encode($pasien->getOriginal('nik')); 
        }

        return view('datapasien', compact('data'));
    }

    /**
     * Menampilkan form untuk membuat data pasien baru.
     */
    public function create()
    {
        return view('tambahdatapasien');
    }

    /**
     * Menyimpan data pasien baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'nik' => 'required|string',
            'nomor' => 'required|string',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'riwayat' => 'nullable|string',
            'tanggal_riwayat' => 'nullable|date',
        ]);

        $key = $this->getEncryptionKey();

        // --- ENKRIPSI SEMUA DATA SENSITIF DENGAN HELPER AES MANUAL ---
        // AES256CBC::encrypt() sekarang tidak memerlukan IV sebagai parameter ketiga,
        // karena ia akan menggenerasi IV secara otomatis dan menyertakannya dalam payload output.
        $encryptedNama = AES256CBC::encrypt($request->nama, $key); // <-- PERBAIKAN DI SINI
        $encryptedNik = AES256CBC::encrypt($request->nik, $key);   // <-- PERBAIKAN DI SINI
        $encryptedNomor = AES256CBC::encrypt($request->nomor, $key); // <-- PERBAIKAN DI SINI
        $encryptedAlamat = AES256CBC::encrypt($request->alamat, $key); // <-- PERBAIKAN DI SINI
        
        DataPasien::create([
            'nama' => $encryptedNama,
            'nik' => $encryptedNik, 
            'nomor' => $encryptedNomor,
            'alamat' => $encryptedAlamat,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        if ($request->filled('riwayat')) {
            $riwayatTanggal = $request->tanggal_riwayat ?: date('Y-m-d');
            $encryptedRiwayat = AES256CBC::encrypt($request->riwayat, $key); // <-- PERBAIKAN DI SINI

            \App\Models\RiwayatPenyakit::create([
                'nik_pasien' => $encryptedNik, 
                'tanggal' => $riwayatTanggal,
                'riwayat' => $encryptedRiwayat,
                'ditambahkan_oleh' => Auth::id(), 
            ]);
        }
        LogAktivitas::catat('Menambahkan data pasien baru ');

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }

    /**
     * Menampilkan form untuk mengedit data pasien tertentu.
     * @param string $nikEncoded NIK pasien yang di-base64 encode dari URL (format payload Base64 JSON)
     */
    public function edit($nikEncoded) 
    {
        $key = $this->getEncryptionKey();

        // Decode NIK terenkripsi penuh dari URL untuk pencarian
        $decodedNikFull = base64_decode($nikEncoded); 

        $pasien = DataPasien::where('nik', $decodedNikFull)->firstOrFail();

        $fieldsToDecrypt = ['nama', 'nik', 'nomor', 'alamat']; 

        foreach ($fieldsToDecrypt as $field) {
            try {
                $encryptedValue = $pasien->getOriginal($field);
                // AES256CBC::decrypt sekarang mengharapkan seluruh payload Base64 JSON
                // Jadi, Anda TIDAK perlu lagi memecah $ivB64 dan $cipherB64 secara manual di sini.
                $pasien->$field = AES256CBC::decrypt($encryptedValue, $key); // <-- PERBAIKAN DI SINI
            } catch (\Throwable $th) {
                $pasien->$field = 'DEKRIPSI_GAGAL';
                Log::error("Dekripsi gagal di edit untuk pasien ID {$pasien->id}, field {$field}: " . $th->getMessage());
            }
        }
        
        $pasien->encrypted_nik_url = $nikEncoded;

        return view('editpasien', compact('pasien'));
    }

    /**
     * Memperbarui data pasien di database.
     * @param Request $request Data dari form
     * @param string $nikEncoded NIK pasien yang di-base64 encode dari URL (format payload Base64 JSON)
     */
    public function update(Request $request, $nikEncoded) 
    {
        $key = $this->getEncryptionKey();

        $decodedNikFull = base64_decode($nikEncoded);

        $pasien = DataPasien::where('nik', $decodedNikFull)->firstOrFail();

        $request->validate([
            'nama' => 'required|string',
            'nik' => 'required|string',
            'nomor' => 'required|string',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
        ]);

        // --- ENKRIPSI DATA UPDATE DENGAN HELPER AES MANUAL ---
        // AES256CBC::encrypt() sekarang tidak memerlukan IV sebagai parameter ketiga,
        // karena ia akan menggenerasi IV secara otomatis dan menyertakannya dalam payload output.
        $pasien->nama = AES256CBC::encrypt($request->nama, $key); // <-- PERBAIKAN DI SINI
        $pasien->nik = AES256CBC::encrypt($request->nik, $key);   // <-- PERBAIKAN DI SINI
        $pasien->nomor = AES256CBC::encrypt($request->nomor, $key); // <-- PERBAIKAN DI SINI
        $pasien->alamat = AES256CBC::encrypt($request->alamat, $key); // <-- PERBAIKAN DI SINI
        $pasien->tanggal_lahir = $request->tanggal_lahir; 

        $pasien->save();
        LogAktivitas::catat('Memperbarui data pasien ');
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil diupdate.');
    }

    /**
     * Menghapus data pasien dari storage.
     * @param string $nikEncoded NIK pasien yang di-base64 encode dari URL (format payload Base64 JSON)
     */
    public function destroy(string $nikEncoded) 
    {
        $decodedNikFull = base64_decode($nikEncoded);

        $pasien = DataPasien::where('nik', $decodedNikFull)->firstOrFail();

        $pasien->delete();
        LogAktivitas::catat('Menghapus data pasien ');

        return redirect()->route('pasien.index')->with('success', 'Data berhasil dihapus.');
    }

    // --- Metode Uji dan Tampilan ---

    /**
     * Menampilkan nilai terenkripsi mentah dari database untuk debugging.
     */
    public function showEncryptedValue()
    {
        $pasien = DataPasien::latest()->first(); 
        
        // Output dari AES256CBC::encrypt() adalah string Base64 JSON Payload
        if ($pasien && !empty($pasien->nama)) {
            $cipherTextForDisplay = $pasien->getOriginal('nama'); 
        } else {
            $cipherTextForDisplay = 'Tidak ada data terenkripsi atau format tidak sesuai untuk ditampilkan.';
        }
        
        return view('showEncrypt', ['cipherText' => $cipherTextForDisplay]);
    }

    /**
     * Melakukan uji enkripsi dan dekripsi serta mengukur waktu.
     */
    public function ujiEnkripsi()
    {
        $key = $this->getEncryptionKey();

        $pasien = \App\Models\DataPasien::latest()->first();

        if (!$pasien) {
            return view('uji-enkripsi', [
                'encryptedData' => [],
                'decryptedData' => [],
                'timingData' => [],
                'error' => 'Data pasien tidak ditemukan. Tambahkan data pasien terlebih dahulu.'
            ]);
        }

        $fields = ['nama', 'nik', 'nomor', 'alamat'];
        $decryptedData = [];
        $encryptedData = [];
        $timingData = [];

        foreach ($fields as $field) {
            try {
                $dbEncryptedValue = $pasien->getOriginal($field);
                
                // Pastikan nilai terenkripsi dari DB valid sebelum mencoba dekripsi/enkripsi ulang
                if (!empty($dbEncryptedValue)) {
                    // Dekripsi dari DB untuk mendapatkan plaintext asli
                    // PANGGIL DECRYPT DENGAN HANYA DUA PARAMETER
                    $originalPlain = AES256CBC::decrypt($dbEncryptedValue, $key); 
                    
                    // ⏱️ Waktu Enkripsi (data asli) - Enkripsi ulang untuk mengukur performa
                    $startEnc = microtime(true);
                    // PANGGIL ENCRYPT DENGAN HANYA DUA PARAMETER
                    $cipherPayload = AES256CBC::encrypt($originalPlain, $key); 
                    $endEnc = microtime(true);

                    // ⏱️ Waktu Dekripsi (data yang baru dienkripsi)
                    $startDec = microtime(true);
                    // PANGGIL DECRYPT DENGAN HANYA DUA PARAMETER
                    $plainResult = AES256CBC::decrypt($cipherPayload, $key); 
                    $endDec = microtime(true);

                    $encryptedData[$field] = $cipherPayload; 
                    $decryptedData[$field] = $plainResult;

                    $timingData[$field] = [
                        'encrypt_time' => ($endEnc - $startEnc), 
                        'decrypt_time' => ($endDec - $startDec), 
                    ];
                } else {
                     $encryptedData[$field] = 'DATA_KOSONG_DI_DB';
                     $decryptedData[$field] = 'N/A';
                     $timingData[$field] = ['encrypt_time' => 0, 'decrypt_time' => 0];
                }
            } catch (\Throwable $th) {
                $encryptedData[$field] = 'ERROR_UJI_ENKRIPSI';
                $decryptedData[$field] = 'ERROR_UJI_DEKRIPSI: ' . $th->getMessage();
                $timingData[$field] = ['encrypt_time' => 0, 'decrypt_time' => 0];
                Log::error("Uji Enkripsi/Dekripsi gagal untuk field {$field}: " . $th->getMessage());
            }
        }

        return view('uji-enkripsi', compact('encryptedData', 'decryptedData', 'timingData'));
    }
}