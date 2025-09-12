<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EncryptionController extends Controller
{
    public function showForm()
    {
        return view('encrypt.form');
    }

    public function processForm(Request $request)
    {
        $startTime = microtime(true); // catat waktu mulai

        $plaintext = $request->input('plaintext');
        $cipher = 'aes-256-cbc';
        $userKey = env('ENCRYPT_KEY', 'default_key_jika_tidak_ada');
        $key = $userKey;

        $ivInput = $request->input('iv'); // ambil IV dari user (optional)

        if ($ivInput && strlen($ivInput) === openssl_cipher_iv_length($cipher)) {
            $iv = $ivInput; // gunakan IV yang diberikan user jika valid
        } else {
            $iv = random_bytes(openssl_cipher_iv_length($cipher)); // buat IV random jika tidak ada atau tidak valid
        }

        $serialized = serialize($plaintext);
        $cipherRaw = openssl_encrypt($serialized, $cipher, $key, OPENSSL_RAW_DATA, $iv);
        $ciphertext = base64_encode($cipherRaw);
        $cipherHex = bin2hex($cipherRaw);
        $ivEncoded = base64_encode($iv);
        $mac = hash_hmac('sha256', $ivEncoded . $ciphertext, $key);

        $jsonPayload = base64_encode(json_encode([
            'iv' => $ivEncoded,
            'value' => $ciphertext,
            'mac' => $mac,
            'tag' => '',
        ]));

        $endTime = microtime(true); // catat waktu selesai

        $elapsed = $endTime - $startTime; // waktu dalam detik, bisa float

        session(['cipherRaw' => $cipherRaw]);

        return view('encrypt.result', compact(
            'plaintext',
            'serialized',
            'ivEncoded',
            'ciphertext',
            'cipherHex',
            'mac',
            'jsonPayload',
            'elapsed'   // kirim ke view
        ));
    }


    // Tambahkan method baru untuk menampilkan ciphertext asli (raw)
    public function showCiphertextAsli()
    {
        // Ambil ciphertext raw dari session
        $cipherRaw = session('cipherRaw');

        // Jika tidak ada data, beri pesan kosong
        if (!$cipherRaw) {
            $cipherRaw = 'Data ciphertext asli tidak tersedia.';
        }

        return view('encrypt.ciphertextasli', compact('cipherRaw'));
    }
}
