<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPasien extends Model
{
    use HasFactory;

    // Menetapkan kolom primary key yang digunakan oleh model
    protected $primaryKey = 'nik';

    // Menonaktifkan auto-increment karena 'nik' bukan auto-increment
    public $incrementing = false;

    // Jika 'nik' bukan integer, set keyType ke 'string'
    protected $keyType = 'string';

    // Daftar kolom yang bisa diisi secara mass-assignment
    protected $fillable = ['nama', 'nik', 'nomor', 'alamat', 'tanggal_lahir'];

    // Tentukan nama tabel (optional, jika tabel berbeda dengan nama model dalam bentuk plural)
    protected $table = 'data_pasien';

    // app/Models/DataPasien.php
    public function riwayatPenyakit()
    {
        return $this->hasMany(RiwayatPenyakit::class, 'nik_pasien', 'nik');
    }
}
