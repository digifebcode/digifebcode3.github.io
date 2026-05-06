<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use Illuminate\Http\Request;

class PendaftarController extends Controller
{
    public function form()
    {
        return view('pendaftar.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'nim'      => 'required|string|max:20|unique:pendaftars,nim',
            'angkatan' => 'required|string|max:10',
            'alamat'   => 'required|string',
            'whatsapp' => 'required|string|max:20',
        ], [
            'nim.unique' => 'NIM ini sudah terdaftar sebelumnya.',
        ]);

        $pendaftar = Pendaftar::create($validated);

        return view('pendaftar.welcome', compact('pendaftar'));
    }
}