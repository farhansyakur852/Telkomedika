<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Helpers\LogAktivitas;


class ProfileController extends Controller
{
    // Tampilkan form edit profil
    public function edit()
    {
        $user = Auth::user();
        LogAktivitas::catat('Mengakses halaman edit profil');
        return view('profiledit', compact('user'));
    }

    // Proses update data profil
    public function update(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role'  => 'required|in:dokter,staff',
        ]);

        $user = User::find(Auth::id()); // pastikan pakai model
        $user->update($request->only(['name', 'email', 'role']));
        LogAktivitas::catat('Memperbarui profil pengguna: ' . $request->name);
        return redirect()->route('dashboard')->with('success', 'Profil berhasil diperbarui.');
    }

    // Tampilkan form ubah password
    public function changePasswordForm()
    {
        LogAktivitas::catat('Mengakses form ubah password');
        return view('ubahpassword');
    }

    // Proses ubah password
    public function changePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::find(Auth::id());
        $user->password = Hash::make($request->password);
        $user->save();
        LogAktivitas::catat('Mengubah password pengguna');
        return redirect()->route('dashboard')->with('success', 'Password berhasil diubah.');
    }
}
