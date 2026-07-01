<?php

namespace App\Http\Controllers;

use App\Models\AlatKebersihan;

class PublicController extends Controller
{
    public function index()
    {
        $items = AlatKebersihan::latest()->get();
        $totalAlat = $items->count();
        $totalBaik = $items->where('kondisi', 'Baik')->count();

        return view('public.home', compact('items', 'totalAlat', 'totalBaik'));
    }

    public function show(AlatKebersihan $alatKebersihan)
    {
        return view('public.show', ['item' => $alatKebersihan]);
    }
}
