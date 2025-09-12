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
    private function getEncryptionKey(): string
    {
        $key = env('ENCRYPT_KEY');
        if (empty($key)) {
            // Ini adalah fallback untuk pengembangan, di produksi harus ada kunci yang valid
            throw new \Exception("ENCRYPT_KEY tidak diatur di file .env.");
        }
        if (strlen($key) !== 32) {
            throw new \Exception("ENCRYPT_KEY di .env harus 32 karakter (256 bit) untuk AES-256.");
        }
        return $key;
    }

    public function index()
    {
        $key = $this->getEncryptionKey();
        $data = DataPasien::orderBy('created_at', 'desc')->paginate(7);

        foreach ($data as $pasien) {

            $fieldsToDecrypt = ['nama', 'nik', 'nomor', 'alamat'];
            foreach ($fieldsToDecrypt as $field) {
                try {
                    $encryptedValue = $pasien->getOriginal($field); // Ambil nilai mentah dari DB
                    // Pastikan nilai tidak kosong sebelum dipecah
                    if (!empty($encryptedValue) && str_contains($encryptedValue, '.')) {
                        list($ivB64, $cipherB64) = explode('.', $encryptedValue, 2); // Limit 2 untuk menghindari masalah jika ada '.' di data
                        $iv = base64_decode($ivB64);
                        $cipher = base64_decode($cipherB64);
                        // Lakukan dekripsi
                        $pasien->$field = AES256CBC::decrypt($cipher, $key, $iv);
                    } else {
                        // Jika format tidak sesuai atau kosong, anggap sebagai error atau data non-enkripsi
                        $pasien->$field = 'FORMAT_INVALID_ATAU_KOSONG: ' . $encryptedValue;
                        Log::warning("Format enkripsi tidak valid untuk pasien ID {$pasien->id}, field {$field}: {$encryptedValue}");
                    }
                } catch (\Throwable $th) {
                    // Tangani error dekripsi (misalnya kunci salah, data rusak)
                    $pasien->$field = 'DEKRIPSI_GAGAL: ' . $th->getMessage();
                    Log::error("Dekripsi gagal untuk pasien ID {$pasien->id}, field {$field}: " . $th->getMessage());
                }
            }
            $encryptedNikForQuery = $pasien->getOriginal('nik'); 
            $riwayats = \App\Models\RiwayatPenyakit::where('nik_pasien', $encryptedNikForQuery)->get();
            foreach ($riwayats as $r) {
                try {
                    $encryptedRiwayatValue = $r->getOriginal('riwayat');
                    if (!empty($encryptedRiwayatValue) && str_contains($encryptedRiwayatValue, '.')) {
                        list($ivB64_r, $cipherB64_r) = explode('.', $encryptedRiwayatValue, 2);
                        $iv_r = base64_decode($ivB64_r);
                        $cipher_r = base64_decode($cipherB64_r);
                        $r->riwayat = AES256CBC::decrypt($cipher_r, $key, $iv_r);
                    } else {
                        $r->riwayat = 'FORMAT_INVALID_RIWAYAT';
                    }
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
    public function create()
    {
        return view('tambahdatapasien');
    }

    public function store(Request $request)
    {
        // Validasi input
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
        $ivNama = Str::random(16); 
        $ivNik = Str::random(16);
        $ivNomor = Str::random(16);
        $ivAlamat = Str::random(16);
        $ivRiwayat = Str::random(16);

        $encryptedNama = base64_encode($ivNama) . '.' . base64_encode(AES256CBC::encrypt($request->nama, $key, $ivNama));
        $encryptedNik = base64_encode($ivNik) . '.' . base64_encode(AES256CBC::encrypt($request->nik, $key, $ivNik));
        $encryptedNomor = base64_encode($ivNomor) . '.' . base64_encode(AES256CBC::encrypt($request->nomor, $key, $ivNomor));
        $encryptedAlamat = base64_encode($ivAlamat) . '.' . base64_encode(AES256CBC::encrypt($request->alamat, $key, $ivAlamat));
        
        DataPasien::create([
            'nama' => $encryptedNama,
            'nik' => $encryptedNik, // PERHATIAN: NIK dienkripsi (IV.CIPHERTEXT base64)
            'nomor' => $encryptedNomor,
            'alamat' => $encryptedAlamat,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        if ($request->filled('riwayat')) {
            $riwayatTanggal = $request->tanggal_riwayat ?: date('Y-m-d');
            $encryptedRiwayat = base64_encode($ivRiwayat) . '.' . base64_encode(AES256CBC::encrypt($request->riwayat, $key, $ivRiwayat));

            \App\Models\RiwayatPenyakit::create([
                'nik_pasien' => $encryptedNik, 
                'tanggal' => $riwayatTanggal,
                'riwayat' => $encryptedRiwayat,
                'ditambahkan_oleh' => Auth::id(), // Pastikan ini terisi jika ada relasi ke User
            ]);
        }
        LogAktivitas::catat('Menambahkan data pasien baru ');

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }

    public function edit($nikEncoded) // Parameter NIK yang sudah di-encode Base64 dari URL
    {
        $key = $this->getEncryptionKey();

        $decodedNikFull = base64_decode($nikEncoded); 

        $pasien = DataPasien::where('nik', $decodedNikFull)->firstOrFail();

        // Dekripsi data untuk ditampilkan di form edit
        $fieldsToDecrypt = ['nama', 'nik', 'nomor', 'alamat'];
        foreach ($fieldsToDecrypt as $field) {
            try {
                $encryptedValue = $pasien->getOriginal($field);
                if (!empty($encryptedValue) && str_contains($encryptedValue, '.')) {
                    list($ivB64, $cipherB64) = explode('.', $encryptedValue, 2);
                    $iv = base64_decode($ivB64);
                    $cipher = base64_decode($cipherB64);
                    $pasien->$field = AES256CBC::decrypt($cipher, $key, $iv);
                } else {
                     $pasien->$field = 'FORMAT_INVALID_ATAU_KOSONG';
                }
            } catch (\Throwable $th) {
                $pasien->$field = 'DEKRIPSI_GAGAL';
                Log::error("Dekripsi gagal di edit untuk pasien ID {$pasien->id}, field {$field}: " . $th->getMessage());
            }
        }
        
        // Simpan NIK terenkripsi yang di-encode Base64 untuk dikirim kembali via form (misal di action URL)
        $pasien->encrypted_nik_url = $nikEncoded;

        return view('editpasien', compact('pasien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $nikEncoded) // Parameter NIK yang sudah di-encode Base64
    {
        $key = $this->getEncryptionKey();

        // Decode NIK terenkripsi penuh dari URL untuk mencari data pasien
        $decodedNikFull = base64_decode($nikEncoded);

        // Cari pasien berdasarkan NIK terenkripsi di database
        $pasien = DataPasien::where('nik', $decodedNikFull)->firstOrFail();

        // Validasi input
        $request->validate([
            'nama' => 'required|string',
            'nik' => 'required|string',
            'nomor' => 'required|string',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            // 'riwayat' => 'nullable|string', // Riwayat diupdate di tempat lain, bukan di update pasien
        ]);

        // --- ENKRIPSI DATA UPDATE DENGAN HELPER AES MANUAL ANDA ---
        // Generate IV baru untuk setiap field yang diupdate
        $ivNama = Str::random(16);
        $ivNik = Str::random(16);
        $ivNomor = Str::random(16);
        $ivAlamat = Str::random(16);

        // Update data terenkripsi di model
        $pasien->nama = base64_encode($ivNama) . '.' . base64_encode(AES256CBC::encrypt($request->nama, $key, $ivNama));
        // PERHATIAN: Jika NIK diupdate, ini akan mengubah nilai NIK terenkripsi
        // dan bisa memutus relasi Foreign Key di RiwayatPenyakit jika tidak ditangani dengan sangat hati-hati.
        // NIK sebagai PK dan juga FK seharusnya tidak diubah.
        $pasien->nik = base64_encode($ivNik) . '.' . base64_encode(AES256CBC::encrypt($request->nik, $key, $ivNik));
        $pasien->nomor = base64_encode($ivNomor) . '.' . base64_encode(AES256CBC::encrypt($request->nomor, $key, $ivNomor));
        $pasien->alamat = base64_encode($ivAlamat) . '.' . base64_encode(AES256CBC::encrypt($request->alamat, $key, $ivAlamat));
        $pasien->tanggal_lahir = $request->tanggal_lahir; 

        $pasien->save();
        LogAktivitas::catat('Memperbarui data pasien ');
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $nikEncoded) // Parameter NIK yang sudah di-encode Base64
    {
        // Decode NIK terenkripsi penuh dari URL untuk mencari data pasien
        $decodedNikFull = base64_decode($nikEncoded);

        // Cari data dengan nik terenkripsi
        $pasien = DataPasien::where('nik', $decodedNikFull)->firstOrFail();

        $pasien->delete();
        LogAktivitas::catat('Menghapus data pasien ');

        return redirect()->route('pasien.index')->with('success', 'Data berhasil dihapus.');
    }

    // --- Metode Uji dan Tampilan ---

    public function showEncryptedValue()
    {
        // Ambil data pasien terakhir dari database
        $pasien = DataPasien::latest()->first(); 
        
        // Asumsi kolom 'nama' berisi data terenkripsi dalam format IV.CIPHERTEXT (base64)
        if ($pasien && !empty($pasien->nama) && str_contains($pasien->nama, '.')) {
            // Ambil hanya bagian ciphertext (setelah IV dan titik)
            list($ivB64, $cipherB64) = explode('.', $pasien->nama, 2);
            $cipherTextForDisplay = $cipherB64; 
        } else {
            $cipherTextForDisplay = 'Tidak ada data terenkripsi atau format tidak sesuai untuk ditampilkan.';
        }
        
        return view('showEncrypt', ['cipherText' => $cipherTextForDisplay]);
    }

    public function ujiEnkripsi()
    {
        $key = $this->getEncryptionKey();

        // Ambil data pasien terbaru (atau bisa juga buat data dummy untuk testing)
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
                // Ambil nilai yang sudah terenkripsi dari DB (format IV.CIPHERTEXT)
                $dbEncryptedValue = $pasien->getOriginal($field);
                
                // Pastikan formatnya benar sebelum dipecah
                if (!empty($dbEncryptedValue) && str_contains($dbEncryptedValue, '.')) {
                    list($ivB64_db, $cipherB64_db) = explode('.', $dbEncryptedValue, 2);
                    $iv_db = base64_decode($ivB64_db);
                    $cipher_db = base64_decode($cipherB64_db);

                    // Dekripsi dari DB untuk mendapatkan plaintext asli
                    $originalPlain = AES256CBC::decrypt($cipher_db, $key, $iv_db);
                    
                    // ⏱️ Waktu Enkripsi (data asli) - Enkripsi ulang untuk mengukur performa
                    $startEnc = microtime(true);
                    $newIv = Str::random(16); // Generate IV baru untuk enkripsi ulang
                    $cipherBinary = AES256CBC::encrypt($originalPlain, $key, $newIv); // Hasilnya binary
                    $endEnc = microtime(true);

                    // ⏱️ Waktu Dekripsi (data yang baru dienkripsi)
                    $startDec = microtime(true);
                    $plainResult = AES256CBC::decrypt($cipherBinary, $key, $newIv); // Gunakan IV yang sama saat dekripsi
                    $endDec = microtime(true);

                    $encryptedData[$field] = base64_encode($newIv) . '.' . base64_encode($cipherBinary); // Simpan dalam format gabungan
                    $decryptedData[$field] = $plainResult;

                    $timingData[$field] = [
                        'encrypt_time' => ($endEnc - $startEnc), // dalam detik
                        'decrypt_time' => ($endDec - $startDec), // dalam detik
                    ];
                } else {
                     $encryptedData[$field] = 'DATA_TIDAK_TERENKRIPSI_ATAU_RUSAK';
                     $decryptedData[$field] = 'N/A';
                     $timingData[$field] = ['encrypt_time' => 0, 'decrypt_time' => 0];
                }
            } catch (\Throwable $th) {
                // Tangkap error jika ada masalah saat pengujian enkripsi/dekripsi
                $encryptedData[$field] = 'ERROR_UJI_ENKRIPSI';
                $decryptedData[$field] = 'ERROR_UJI_DEKRIPSI: ' . $th->getMessage();
                $timingData[$field] = ['encrypt_time' => 0, 'decrypt_time' => 0];
                Log::error("Uji Enkripsi/Dekripsi gagal untuk field {$field}: " . $th->getMessage());
            }
        }

        return view('uji-enkripsi', compact('encryptedData', 'decryptedData', 'timingData'));
    }
}