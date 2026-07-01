<?php

namespace App\Http\Controllers;

use App\Models\AlatKebersihan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlat = AlatKebersihan::count();
        $totalBaik = AlatKebersihan::where('kondisi', 'Baik')->count();
        $totalRusakRingan = AlatKebersihan::where('kondisi', 'Rusak Ringan')->count();
        $totalRusakBerat = AlatKebersihan::where('kondisi', 'Rusak Berat')->count();
        $itemTerbaru = AlatKebersihan::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalAlat',
            'totalBaik',
            'totalRusakRingan',
            'totalRusakBerat',
            'itemTerbaru'
        ));
    }
}
