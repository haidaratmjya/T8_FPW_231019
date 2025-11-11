@extends('layouts.app')

@section('content')
    <h1>Welcome to Tambah Buku page</h1>
    <form action="/simpan-buku" method="post">
        @csrf
        <div>
            <label for="">Judul</label>
            <input type="text" name="judul" required>
        </div>
        <div>
            <label for="">Pengarang</label>
            <input type="text" name="pengarang" required>
        </div>
        <div>
            <label for="">Penerbit</label>
            <input type="text" name="penerbit" required>
        </div>
        <div>
            <label for="">Kategori Buku</label>
            <select name="kategori_buku_id" required>
                <option value="">-- Pilih Kategori --</option>
                @php
                    $kategoriBuku = [
                        ['nama_kategori' => 'Drama'],
                        ['nama_kategori' => 'Slice of life'],
                        ['nama_kategori' => 'Horor'],
                        ['nama_kategori' => 'Action'],
                        ['nama_kategori' => 'Psychological'],
                    ];
                @endphp
                @foreach ($kategoriBuku as $index => $kategori)
                    <option value="{{ $index + 1 }}">{{ $kategori['nama_kategori'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit">Simpan</button>
        </div>
    </form>
@endsection
