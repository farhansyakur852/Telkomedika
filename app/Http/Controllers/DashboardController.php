<?php

namespace App\Http\Controllers;

use App\Models\DataPasien;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kunjungan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Jumlah pasien (role 'pasien')
        $jumlahPasien = DataPasien::count();

        // Jumlah dokter aktif (role 'dokter' dan last_login_at 30 hari terakhir)
        $jumlahDokter = User::where('role', 'dokter')->count();


        // Kunjungan hari ini
        $kunjunganHariIni = Kunjungan::whereDate('visited_at', Carbon::today())->count();

        // Total kunjungan keseluruhan
        $totalKunjungan = Kunjungan::count();

        // Data kunjungan per bulan tahun ini
        $kunjunganPerBulan = Kunjungan::select(
                DB::raw('MONTH(visited_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('visited_at', Carbon::now()->year)
            ->groupBy(DB::raw('MONTH(visited_at)'))
            ->orderBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // Buat array 12 bulan, isi 0 jika tidak ada data
        $kunjunganChartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $kunjunganChartData[] = $kunjunganPerBulan[$i] ?? 0;
        }

        return view('dashboard', compact(
            'jumlahPasien',
            'jumlahDokter',
            'kunjunganHariIni',
            'totalKunjungan',
            'kunjunganChartData'
        ));
    }
}
