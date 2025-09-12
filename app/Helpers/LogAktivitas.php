<?php

namespace App\Helpers;

use App\Models\Aktivitas;
use Illuminate\Support\Facades\Auth;

class LogAktivitas
{
    /**
     * Mencatat aktivitas user yang sedang login.
     *
     * @param string $deskripsi Aktivitas yang dilakukan
     */
    public static function catat(string $deskripsi)
    {
        if (Auth::check()) {
            Aktivitas::create([
                'user_name' => Auth::user()->name,
                'role'      => Auth::user()->role,
                'aktivitas' => $deskripsi,
            ]);
        }
    }
}
