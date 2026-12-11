<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function beranda()
    {
        return view('tamu.beranda');
    }

    public function dataGuru(Request $request)
    {
        $search = $request->input('search');
        $gurus = Guru::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('mapel', 'like', "%{$search}%");
        })->latest()->get();

        return view('tamu.data-guru', compact('gurus', 'search'));
    }

    public function about()
    {
        return view('tamu.about');
    }
}