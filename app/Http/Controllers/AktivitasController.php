<?php

namespace App\Http\Controllers;
use App\Models\Aktivitas;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
public function index()
    {
        $logs = Aktivitas::latest()->paginate(10); // atau ->get()
        return view('aktivitas', compact('logs'));
    }
}
