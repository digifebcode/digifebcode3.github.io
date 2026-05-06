<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function form()
    {
        return view('aspirasi.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengirim' => 'required|string|max:255',
            'isi_aspirasi'  => 'required|string',
        ]);

        Aspirasi::create($validated);

        return view('aspirasi.sukses');
    }
}