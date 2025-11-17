@extends('layout.sourcelayout')
@section('content')
@section('title', 'Tambah Siswa')
<html lang="en">
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
</head>
<body>
    <h1>Tambah Data Siswa Baru</h1>
    
    <form method="POST" action="{{ route('siswa.store') }}">
        @csrf {{-- Token wajib untuk keamanan Laravel --}}

        <div>
            <label for="nis">NIS:</label>
            <input type="text" id="nis" name="nis" value="{{ old('nis') }}" required>
            {{-- Tampilkan error validasi jika ada --}}
            @error('nis') <p style="color: red;">{{ $message }}</p> @enderror
        </div>
        
        <br>

        <div>
            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
            @error('nama') <p style="color: red;">{{ $message }}</p> @enderror
        </div>

        <br>

        <div>
            <label for="kelas">Kelas:</label>
            <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}" required>
            @error('kelas') <p style="color: red;">{{ $message }}</p> @enderror
        </div>

        <br>

        <button type="submit">Simpan Data Siswa</button>
    </form>
</body>
</html>
