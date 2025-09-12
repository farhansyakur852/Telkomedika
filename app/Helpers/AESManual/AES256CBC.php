<?php

namespace App\Helpers\AESManual;

use App\Helpers\AESManual\AESCore;
use App\Helpers\AESManual\SBox;
use Illuminate\Support\Str; // Untuk Str::random()
use Illuminate\Support\Facades\Log; // Untuk logging
// use Illuminate\Support\Facades\Config; // Opsional: jika mau ambil langsung dari config/app.php

class AES256CBC
{
    // Hapus metode getMacKey yang lama jika ada, atau buat baru seperti ini
    // Kunci MAC tidak lagi diturunkan secara otomatis dari kunci enkripsi di sini,
    // melainkan diambil secara terpisah.

    /**
     * Mengambil kunci MAC dari environment.
     * Kunci MAC ini haruslah 32 byte (256 bit) dan berbeda dari kunci enkripsi.
     * @return string
     * @throws \Exception Jika MAC_KEY tidak diatur atau panjangnya tidak sesuai.
     */
    private static function getMacKey(): string
    {
        $macKey = env('MAC_KEY'); // Mengambil dari .env
        // Atau jika Anda simpan di config/app.php: $macKey = Config::get('app.mac_key');

        if (empty($macKey)) {
            throw new \Exception("MAC_KEY tidak diatur di file .env. Harap tambahkan kunci MAC (32 byte).");
        }
        // HMAC-SHA256 membutuhkan kunci setidaknya sepanjang hash outputnya (256 bit atau 32 byte)
        if (strlen($macKey) !== 32) {
            throw new \Exception("MAC_KEY di .env harus 32 karakter (256 bit). Panjang saat ini: " . strlen($macKey));
        }
        return $macKey;
    }

    /**
     * Menghitung Message Authentication Code (MAC) untuk integritas data.
     * @param string $iv Initialization Vector (biner)
     * @param string $ciphertext Binary ciphertext
     * @param string $macKey Binary MAC key
     * @return string Hexadecimal MAC
     */
    private static function calculateMac(string $iv, string $ciphertext, string $macKey): string
    {
        // MAC dihitung dari IV dan Ciphertext menggunakan HMAC-SHA256
        return hash_hmac('sha256', $iv . $ciphertext, $macKey, false); // false untuk output heksadesimal
    }

    /**
     * Mengenkripsi plaintext menggunakan AES-256-CBC dengan MAC.
     * @param string $plaintext Data yang akan dienkripsi
     * @param string $encryptionKey Kunci enkripsi (32 byte)
     * @param string|null $iv Initialization Vector (16 byte), akan digenerate jika null
     * @return string Base64-encoded JSON payload (iv, value, mac, tag)
     * @throws \Exception Jika IV tidak valid atau kunci enkripsi/MAC tidak valid.
     */
    public static function encrypt(string $plaintext, string $encryptionKey, ?string $iv = null): string
    {
        // Validasi kunci enkripsi
        if (strlen($encryptionKey) !== 32) {
            throw new \Exception("Kunci enkripsi harus 32 byte untuk AES-256.");
        }

        $sbox = SBox::getSBox();
        $macKey = self::getMacKey(); // Mengambil kunci MAC dari metode baru

        // Jika IV tidak diberikan, generate secara otomatis (praktik terbaik)
        if (is_null($iv)) {
            $iv = Str::random(16); // IV harus 16 byte
        } elseif (strlen($iv) !== 16) {
            throw new \Exception("IV harus 16 byte.");
        }

        $plaintextPadded = AESCore::pkcs7Pad($plaintext);
        $blocks = str_split($plaintextPadded, 16);
        $ciphertextBinary = ''; // Akan menyimpan ciphertext biner

        $prev = $iv;

        foreach ($blocks as $block) {
            $xored = AESCore::xorBlock($block, $prev);
            $encrypted = self::encryptBlock($xored, $encryptionKey, $sbox); // Menggunakan $encryptionKey
            $ciphertextBinary .= $encrypted;
            $prev = $encrypted;
        }

        // Membentuk Output Mirip Laravel
        $ivBase64 = base64_encode($iv);
        $valueBase64 = base64_encode($ciphertextBinary);
        $mac = self::calculateMac($iv, $ciphertextBinary, $macKey);

        $encryptedPayload = [
            'iv' => $ivBase64,
            'value' => $valueBase64,
            'mac' => $mac,
            'tag' => '', // AES-256-CBC tidak menggunakan tag secara default (beda dengan GCM)
        ];

        return base64_encode(json_encode($encryptedPayload));
    }

    /**
     * Mendekripsi payload AES-256-CBC dengan verifikasi MAC.
     * @param string $payloadBase64 Base64-encoded JSON payload
     * @param string $encryptionKey Kunci enkripsi (32 byte)
     * @return string Plaintext yang telah didekripsi
     * @throws \Exception Jika payload tidak valid, MAC mismatch, atau kunci tidak valid.
     */
    public static function decrypt(string $payloadBase64, string $encryptionKey): string
    {
        // Validasi kunci enkripsi
        if (strlen($encryptionKey) !== 32) {
            throw new \Exception("Kunci enkripsi harus 32 byte untuk AES-256.");
        }

        $invSbox = SBox::getInvSBox();
        $macKey = self::getMacKey(); // Mengambil kunci MAC dari metode baru

        // Mendekode Output Mirip Laravel
        $decodedPayloadJson = base64_decode($payloadBase64);
        $payload = json_decode($decodedPayloadJson, true);

        // Validasi format payload
        if (!isset($payload['iv'], $payload['value'], $payload['mac'])) {
            throw new \Exception("Payload enkripsi tidak dalam format yang valid (IV, Value, MAC missing).");
        }

        $iv = base64_decode($payload['iv']);
        $ciphertextBinary = base64_decode($payload['value']);
        $receivedMac = $payload['mac'];

        // Validasi IV
        if (strlen($iv) !== 16) {
            throw new \Exception("IV di payload tidak 16 byte.");
        }

        // Verifikasi MAC (Message Authentication Code)
        $expectedMac = self::calculateMac($iv, $ciphertextBinary, $macKey);
        // Penting: Menggunakan hash_equals() untuk mencegah serangan timing attacks
        if (!hash_equals($receivedMac, $expectedMac)) {
            Log::error("MAC Mismatch: received=$receivedMac, expected=$expectedMac. Data mungkin telah diubah atau kunci salah.");
            throw new \Exception("MAC mismatch. Data mungkin telah diubah atau kunci salah.");
        }

        // Lanjutkan proses dekripsi
        $blocks = str_split($ciphertextBinary, 16);
        $plaintextBinary = '';
        $prev = $iv;

        foreach ($blocks as $block) {
            $decrypted = self::decryptBlock($block, $encryptionKey, $invSbox); // Menggunakan $encryptionKey
            $xored = AESCore::xorBlock($decrypted, $prev);
            $plaintextBinary .= $xored;
            $prev = $block; // Di CBC, prev untuk dekripsi adalah ciphertext block saat ini
        }

        return AESCore::pkcs7Unpad($plaintextBinary);
    }

    // Metode encryptBlock dan decryptBlock tetap sama seperti yang sudah diperbaiki sebelumnya
    private static function encryptBlock(string $block, string $key, array $sbox): string
    {
        $state = AESCore::strToMatrix($block);
        $roundKeys = AESCore::keyExpansion($key, $sbox);

        $state = AESCore::addRoundKey($state, $roundKeys[0]);

        for ($i = 1; $i < 14; $i++) {
            $state = AESCore::subBytes($state, $sbox);
            $state = AESCore::shiftRows($state);
            $state = AESCore::mixColumns($state);
            $state = AESCore::addRoundKey($state, $roundKeys[$i]);
        }

        $state = AESCore::subBytes($state, $sbox);
        $state = AESCore::shiftRows($state);
        $state = AESCore::addRoundKey($state, $roundKeys[14]);

        return AESCore::matrixToStr($state);
    }

    private static function decryptBlock(string $block, string $key, array $invSbox): string
    {
        $state = AESCore::strToMatrix($block);
        $roundKeys = AESCore::keyExpansion($key, SBox::getSBox()); 

        $state = AESCore::addRoundKey($state, $roundKeys[14]);

        for ($round = 13; $round > 0; $round--) { 
            $state = AESCore::invShiftRows($state);
            $state = AESCore::invSubBytes($state, $invSbox);
            $state = AESCore::addRoundKey($state, $roundKeys[$round]);
            $state = AESCore::invMixColumns($state);
        }

        $state = AESCore::invShiftRows($state);
        $state = AESCore::invSubBytes($state, $invSbox);
        $state = AESCore::addRoundKey($state, $roundKeys[0]);

        return AESCore::matrixToStr($state);
    }
}