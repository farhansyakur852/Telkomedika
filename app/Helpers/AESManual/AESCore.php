<?php

namespace App\Helpers\AESManual;

use App\Helpers\AESManual\SBox;

class AESCore
{
    public static function pkcs7Pad(string $data, int $blockSize = 16): string
    {
        $padLen = $blockSize - (strlen($data) % $blockSize);
        return $data . str_repeat(chr($padLen), $padLen);
    }

    public static function pkcs7Unpad(string $data): string
    {
        $padLen = ord(substr($data, -1));
        return substr($data, 0, -$padLen);
    }

    public static function xorBlock(string $a, string $b): string
    {
        return $a ^ $b;
    }

    public static function strToMatrix(string $str): array
    {
        $bytes = array_map('ord', str_split($str));
        $matrix = [];
        for ($i = 0; $i < 4; $i++) {
            $matrix[$i] = [];
            for ($j = 0; $j < 4; $j++) {
                $matrix[$i][$j] = $bytes[$j * 4 + $i];
            }
        }
        return $matrix;
    }

    public static function matrixToStr(array $matrix): string
    {
        $str = '';
        for ($j = 0; $j < 4; $j++) {
            for ($i = 0; $i < 4; $i++) {
                $str .= chr($matrix[$i][$j]);
            }
        }
        return $str;
    }

    public static function addRoundKey(array $state, array $roundKey): array
    {
        for ($i = 0; $i < 4; $i++) {
            for ($j = 0; $j < 4; $j++) {
                $state[$i][$j] ^= $roundKey[$j][$i];
            }
        }
        return $state;
    }

    public static function subBytes(array $state, array $sbox): array
    {
        foreach ($state as &$row) {
            foreach ($row as &$byte) {
                $byte = $sbox[$byte];
            }
        }
        return $state;
    }

    public static function invSubBytes(array $state, array $invSbox): array
    {
        foreach ($state as &$row) {
            foreach ($row as &$byte) {
                $byte = $invSbox[$byte];
            }
        }
        return $state;
    }

    public static function shiftRows(array $state): array
    {
        for ($i = 1; $i < 4; $i++) {
            $state[$i] = array_merge(
                array_slice($state[$i], $i),
                array_slice($state[$i], 0, $i)
            );
        }
        return $state;
    }

    public static function invShiftRows(array $state): array
    {
        for ($i = 1; $i < 4; $i++) {
            $state[$i] = array_merge(
                array_slice($state[$i], -$i),
                array_slice($state[$i], 0, -$i)
            );
        }
        return $state;
    }

    public static function mixColumns(array $state): array
    {
        for ($j = 0; $j < 4; $j++) {
            $a = [];
            $b = [];
            for ($i = 0; $i < 4; $i++) {
                $a[$i] = $state[$i][$j];
                $b[$i] = $state[$i][$j] & 0x80 ? (($state[$i][$j] << 1) ^ 0x1b) & 0xff : ($state[$i][$j] << 1);
            }
            $state[0][$j] = $b[0] ^ $a[1] ^ $b[1] ^ $a[2] ^ $a[3];
            $state[1][$j] = $a[0] ^ $b[1] ^ $a[2] ^ $b[2] ^ $a[3];
            $state[2][$j] = $a[0] ^ $a[1] ^ $b[2] ^ $a[3] ^ $b[3];
            $state[3][$j] = $a[0] ^ $b[0] ^ $a[1] ^ $a[2] ^ $b[3];
        }
        return $state;
    }

    public static function invMixColumns(array $state): array
    {
        for ($j = 0; $j < 4; $j++) {
            $s0 = $state[0][$j];
            $s1 = $state[1][$j];
            $s2 = $state[2][$j];
            $s3 = $state[3][$j];

            $state[0][$j] = self::gmul($s0, 0x0e) ^ self::gmul($s1, 0x0b) ^ self::gmul($s2, 0x0d) ^ self::gmul($s3, 0x09);
            $state[1][$j] = self::gmul($s0, 0x09) ^ self::gmul($s1, 0x0e) ^ self::gmul($s2, 0x0b) ^ self::gmul($s3, 0x0d);
            $state[2][$j] = self::gmul($s0, 0x0d) ^ self::gmul($s1, 0x09) ^ self::gmul($s2, 0x0e) ^ self::gmul($s3, 0x0b);
            $state[3][$j] = self::gmul($s0, 0x0b) ^ self::gmul($s1, 0x0d) ^ self::gmul($s2, 0x09) ^ self::gmul($s3, 0x0e);
        }
        return $state;
    }

    private static function gmul(int $a, int $b): int
    {
        $p = 0;
        for ($i = 0; $i < 8; $i++) {
            if ($b & 1) {
                $p ^= $a;
            }
            $hiBitSet = $a & 0x80;
            $a = ($a << 1) & 0xFF;
            if ($hiBitSet) {
                $a ^= 0x1b;
            }
            $b >>= 1;
        }
        return $p;
    }

    public static function keyExpansion(string $key, array $sbox): array
    {
        $keyBytes = array_map('ord', str_split($key));
        $Nk = 8; // 256-bit key
        $Nb = 4;
        $Nr = 14;
        $w = [];

        for ($i = 0; $i < $Nk; $i++) {
            $w[$i] = array_slice($keyBytes, $i * 4, 4);
        }

        for ($i = $Nk; $i < $Nb * ($Nr + 1); $i++) {
            $temp = $w[$i - 1];
            if ($i % $Nk === 0) {
                $temp = SBox::subWord(SBox::rotWord($temp), $sbox);
                $rcon = SBox::rcon(intval($i / $Nk));
                $temp = array_map(fn($b, $r) => $b ^ $r, $temp, $rcon);
            } elseif ($Nk > 6 && $i % $Nk === 4) {
                $temp = SBox::subWord($temp, $sbox);
            }
            $w[$i] = array_map(fn($b, $t) => $b ^ $t, $w[$i - $Nk], $temp);
        }

        $roundKeys = [];
        for ($i = 0; $i <= $Nr; $i++) {
            $roundKey = [];
            for ($j = 0; $j < $Nb; $j++) {
                $roundKey[] = $w[$i * $Nb + $j];
            }
            $roundKeys[] = $roundKey;
        }

        return $roundKeys;
    }
}
