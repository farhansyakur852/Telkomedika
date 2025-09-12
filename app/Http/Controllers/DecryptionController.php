<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DecryptionController extends Controller
{
    public function showForm()
    {
        return view('decrypt.form'); // form yang sudah saya buat sebelumnya
    }

    public function processForm(Request $request)
    {
        $request->validate([
            'ciphertext' => 'required|string',
            'iv' => 'required|string',
        ]);

        $ciphertextBase64 = $request->input('ciphertext');
        $ivBase64 = $request->input('iv');

        $cipher = 'aes-256-cbc';
        $userKey = env('ENCRYPT_KEY', 'default_key_jika_tidak_ada');
        $key = $userKey;

        $cipherRaw = base64_decode($ciphertextBase64);
        $iv = base64_decode($ivBase64);

        $startTime = microtime(true);
        $decryptedSerialized = openssl_decrypt($cipherRaw, $cipher, $key, OPENSSL_RAW_DATA, $iv);
        $endTime = microtime(true);

        if ($decryptedSerialized === false) {
            return back()->withErrors(['ciphertext' => 'Gagal mendekripsi data. Pastikan input benar.']);
        }

        $plaintext = @unserialize($decryptedSerialized);

        if ($plaintext === false && $decryptedSerialized !== 'b:0;') {
            return back()->withErrors(['ciphertext' => 'Data terdekripsi tapi gagal unserialize.']);
        }

        $elapsedMs = round(($endTime - $startTime) * 1000, 4); // waktu dalam ms dengan 4 desimal

        return view('decrypt.result', compact('plaintext', 'ciphertextBase64', 'ivBase64', 'elapsedMs'));
    }

    public function showDecryptPayloadForm()
    {
        return view('decrypt.payloadform');
    }

    public function processDecryptPayload(Request $request)
    {
        $payloadBase64 = $request->input('payload');

        if (!$payloadBase64) {
            return back()->withErrors('Payload harus diisi')->withInput();
        }

        $userKey = env('ENCRYPT_KEY', 'default_key_jika_tidak_ada');
        $key = $userKey; // hash kunci menjadi 32 byte
        $cipher = 'aes-256-cbc';

        $jsonPayload = base64_decode($payloadBase64);
        $payload = json_decode($jsonPayload, true);

        if (!$payload || !isset($payload['iv'], $payload['value'])) {
            return back()->withErrors('Payload tidak valid')->withInput();
        }

        $iv = base64_decode($payload['iv']);
        $cipherRaw = base64_decode($payload['value']);

        $startTime = microtime(true);
        $decrypted = openssl_decrypt($cipherRaw, $cipher, $key, OPENSSL_RAW_DATA, $iv);
        $endTime = microtime(true);

        if ($decrypted === false) {
            return back()->withErrors('Dekripsi gagal, cek payload dan key')->withInput();
        }

        $plaintext = @unserialize($decrypted);
        if ($plaintext === false && $decrypted !== 'b:0;') {
            $plaintext = $decrypted;
        }

        $elapsedMs = round(($endTime - $startTime) * 1000, 4);

        return view('decrypt.payloadresult', compact('plaintext', 'payloadBase64', 'elapsedMs'));
    }
}
