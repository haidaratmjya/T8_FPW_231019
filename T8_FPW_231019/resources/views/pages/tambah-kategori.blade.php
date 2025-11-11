@extends('layouts.app')

@section('content')
    <h2>Tambah Kategori Buku</h2>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- Pesan error --}}
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <label>Nama Kategori:</label><br>
        <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" required><br><br>

        <button type="submit">Simpan</button>
    </form>

@endsection
