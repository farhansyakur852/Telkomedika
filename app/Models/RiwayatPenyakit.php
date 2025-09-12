<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPenyakit extends Model
{
    use HasFactory;

    protected $table = 'riwayat_penyakit';

    protected $fillable = [
        'nik_pasien',
        'tanggal',
        'riwayat',
    ];

    // Relasi ke DataPasien berdasarkan nik_pasien -> nik
    public function pasien()
    {
        return $this->belongsTo(DataPasien::class, 'nik_pasien', 'nik');
    }

    // Relasi ke User yang menambahkan data riwayat
    public function user()
    {
        return $this->belongsTo(User::class, 'ditambahkan_oleh');
    }
}
