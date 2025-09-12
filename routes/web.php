<?php

use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TambahDataPasienController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\RegisterController;
use App\Models\Kunjungan;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendaftaranPasienController;   
use App\Http\Controllers\RiwayatPenyakitController;
use App\Http\Controllers\EncryptionController;
use App\Http\Controllers\DecryptionController;
use App\Http\Controllers\HalamanUtamaController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\AktivitasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Ini adalah definisi semua route untuk aplikasi web kamu.
| Semua route yang memerlukan login dilindungi oleh middleware('auth')
*/

// ================= AUTH ================= //

// Tampilkan halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Proses login (method POST)
Route::post('/login', [AuthController::class, 'login']);

// Logout user
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= DASHBOARD ================= //

// Dashboard hanya bisa diakses setelah login

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


// ================= MENU SAMPING ================= //

// Halaman data pasien, menampilkan semua data pasien
Route::get('/pasien', [TambahDataPasienController::class, 'index'])->name('pasien.index');

// Form tambah data pasien
Route::get('/tambahdatapasien', [TambahDataPasienController::class, 'create'])->name('tambahdatapasien.create');

// Proses simpan data pasien (dari form tambah)
Route::post('/tambahdatapasien', [TambahDataPasienController::class, 'store'])->name('tambahdatapasien.store');

// Menggunakan NIK sebagai parameter untuk edit, show, dan destroy
Route::get('/pasien/{nik}/edit', [TambahDataPasienController::class, 'edit'])->name('pasien.edit');
Route::put('/editpasien/{nik}', [TambahDataPasienController::class, 'update'])->name('updatepasien');
// Route::get('/showpasien/{nik}', [TambahDataPasienController::class, 'show'])->name('showpasien');
Route::delete('/hapuspasien/{nik}', [TambahDataPasienController::class, 'destroy'])->name('hapuspasien');

Route::get('/riwayat-pasien/{nik}', [RiwayatPenyakitController::class, 'getRiwayatPasien']);


Route::post('/file/encrypt', [FileController::class, 'encrypt'])->name('file.encrypt');
Route::post('/file/decrypt', [FileController::class, 'decrypt'])->name('file.decrypt');
Route::get('/listfile', [FileController::class, 'list'])->name('file.list');

// Halaman kunjungan
Route::get('/kunjungan', function () {
    return view('kunjungan');
})->name('kunjungan');
Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas');

// Halaman laporan
Route::get('/file', function () {
    return view('file');
})->name('file');


Route::get('/showEncrypt', [TambahDataPasienController::class, 'showEncryptedValue']);


// routes/web.php

Route::get('/pendaftaran', [PendaftaranPasienController::class, 'create']);
Route::post('/pendaftaran', [PendaftaranPasienController::class, 'store']);



Route::get('/halamanutama', function () {
    if (Auth::check()) {
        Kunjungan::create([
            'user_id' => Auth::id(),
            'visited_at' => now(),
            'page' => 'halamanutama',
        ]);
    }

    return view('halamanutama');
})->name('halamanutama');


Route::delete('/file/{id}', [FileController::class, 'destroy'])->name('file.delete');

// Route untuk menampilkan form register
Route::get('/register', function () {
    return view('register');  // pastikan kamu punya view ini
})->name('register');

// Route untuk proses submit form register
Route::post('/register', [RegisterController::class, 'store']);


Route::middleware(['auth'])->group(function () {
    Route::get('/profiledit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profiledit', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/ubahpassword', [ProfileController::class, 'changePasswordForm'])->name('password.edit');
    Route::put('/ubahpassword', [ProfileController::class, 'changePassword'])->name('password.update');
});

Route::get('/daftar', [PendaftaranPasienController::class, 'create'])->name('pendaftaran.create');
Route::post('/daftar', [PendaftaranPasienController::class, 'store'])->name('pendaftaran.store');
Route::get('/pasien/{nik}/riwayat', [RiwayatPenyakitController::class, 'index'])->name('riwayat.index');
Route::post('/pasien/{nik}/riwayat', [RiwayatPenyakitController::class, 'store'])->name('riwayat.store');


Route::get('/', function () {
    return redirect('/halamanutama');
});

Route::get('/riwayat/{id}/edit', [RiwayatPenyakitController::class, 'edit'])->name('riwayat.edit');
Route::put('/riwayat/{id}', [RiwayatPenyakitController::class, 'update'])->name('riwayat.update');
Route::delete('/riwayat/{id}', [RiwayatPenyakitController::class, 'destroy'])->name('riwayat.destroy');


Route::get('/encrypt-form', [EncryptionController::class, 'showForm']);
Route::post('/encrypt-process', [EncryptionController::class, 'processForm'])->name('encrypt.process');
// Route untuk halaman ciphertext asli
Route::get('/encrypt-ciphertextasli', [EncryptionController::class, 'showCiphertextAsli']);


Route::get('/decrypt-form', [DecryptionController::class, 'showForm'])->name('decrypt.form');
Route::post('/decrypt-process', [DecryptionController::class, 'processForm'])->name('decrypt.process');

Route::get('/decrypt-payloadform', [DecryptionController::class, 'showDecryptPayloadForm'])->name('decrypt.payload.form');
Route::post('/decrypt-payloadprocess', [DecryptionController::class, 'processDecryptPayload'])->name('decrypt.payload.process');

Route::get('/', [HalamanUtamaController::class, 'index']);

Route::get('/antrian', [AntrianController::class, 'form'])->name('form');
Route::post('/antrian/ambil', [AntrianController::class, 'ambilNomor'])->name('ambil.nomor');

Route::get('/antrianstaff', [AntrianController::class, 'index'])->name('staff.antrian');
Route::post('/antrianstaff/update/{id}', [AntrianController::class, 'update'])->name('staff.antrian.update');

Route::get('/antrian/cek', [AntrianController::class, 'formCek'])->name('antrian.cek.form');
Route::post('/antrian/cek', [AntrianController::class, 'cekStatus'])->name('antrian.cek');

Route::post('/kirim-pesan', [PesanController::class, 'store'])->name('kirim.pesan');

Route::get('/staff/pesan', [PesanController::class, 'index'])->name('staff.pesan');

Route::get('/uji-enkripsi', [TambahDataPasienController::class, 'ujiEnkripsi'])->name('uji.enkripsi');
