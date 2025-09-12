<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    protected $table = 'aktivitas'; // optional jika sesuai konvensi

    protected $fillable = [
        'user_name',
        'role',
        'aktivitas',
        'waktu',
    ];

    public $timestamps = true; // default true, bisa dihapus jika tidak ingin diubah
}
