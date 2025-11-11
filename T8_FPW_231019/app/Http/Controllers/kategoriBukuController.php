<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriBuku;

class KategoriBukuController extends Controller
{
    public function create()
    {
        return view('pages.tambah-kategori');
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        KategoriBuku::create($validasi);

        return redirect('/buku');
    }
}
