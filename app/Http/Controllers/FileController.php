<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\File; // pastikan ada model untuk database

class FileController extends Controller
{
    public function encrypt(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'key' => 'required|string'
        ]);

        $file = $request->file('file');
        $key = $request->input('key');

        // Baca isi file
        $content = file_get_contents($file->getRealPath());

        // Enkripsi AES sederhana
        $encrypted = openssl_encrypt($content, 'aes-256-cbc', $key, 0, substr(hash('sha256', $key), 0, 16));

        $fileName = 'encrypted_' . time() . '.aes';
        $filePath = 'files/' . $fileName;

        // Simpan ke storage
        Storage::disk('public')->put($filePath, $encrypted);

        // Simpan metadata ke database
        $existing = File::where('original_name', $file->getClientOriginalName())->first();

        if ($existing) {
            // Jika file dengan nama yang sama sudah ada, update saja
            $existing->update([
                'stored_name' => $fileName,
                'path' => $filePath,
                'type' => 'encrypted',
                'original_extension' => $file->getClientOriginalExtension()
            ]);
        } else {
            // Kalau belum ada, baru buat entri baru
            File::create([
                'original_name' => $file->getClientOriginalName(),
                'stored_name' => $fileName,
                'path' => $filePath,
                'type' => 'encrypted',
                'original_extension' => $file->getClientOriginalExtension()
            ]);
        }


        // Unduh file otomatis
        return response()->download(storage_path('app/public/' . $filePath))->deleteFileAfterSend(false);
    }

    public function decrypt(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'key' => 'required|string'
        ]);

        $uploaded = $request->file('file');
        $key = $request->input('key');
        $content = file_get_contents($uploaded->getRealPath());

        $decrypted = openssl_decrypt($content, 'aes-256-cbc', $key, 0, substr(hash('sha256', $key), 0, 16));

        if ($decrypted === false) {
            return back()->withErrors(['key' => 'Kunci salah atau file rusak!']);
        }

        // Ambil metadata file berdasarkan nama file yang diupload
        $originalFile = File::where('stored_name', $uploaded->getClientOriginalName())->first();

        // Jika tidak ditemukan, fallback ke .txt
        $extension = $originalFile->original_extension ?? 'txt';
        $originalName = $originalFile->original_name ?? 'decrypted_file.' . $extension;

        $fileName = 'decrypted_' . time() . '.' . $extension;
        $filePath = 'files/' . $fileName;

        Storage::disk('public')->put($filePath, $decrypted);

        if ($originalFile) {
            // Jika ditemukan, update status dan informasi file
            $originalFile->update([
                'stored_name' => $fileName,
                'path' => $filePath,
                'type' => 'decrypted'
            ]);
        } else {
            // Jika tidak ditemukan, buat entri baru
            File::create([
                'original_name' => $originalName,
                'stored_name' => $fileName,
                'path' => $filePath,
                'type' => 'decrypted',
                'original_extension' => $extension
            ]);
        }

        return response()->download(storage_path('app/public/' . $filePath), $originalName)->deleteFileAfterSend(false);
    }


    public function list()
    {
        $files = File::all();
        return view('listfile', compact('files'));
    }

    public function destroy($id)
    {
        $file = File::findOrFail($id);

        // Hapus file fisik dari storage
        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        // Hapus dari database
        $file->delete();

        return redirect()->route('file.list')->with('success', 'File berhasil dihapus.');
    }
}
