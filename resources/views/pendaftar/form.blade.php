@extends('layouts.app')
@section('title', 'Pendaftaran Anggota - HIMATIF UTS')

@section('content')
<div class="content-box">
    <div class="content-header">
        <h1>📝 Pendaftaran Pengurus</h1>
        <p>Himpunan Mahasiswa Informatika UTS</p>
    </div>
    <div class="content-body">
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    ⚠️ {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('pendaftar.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap Anda" required>
                @error('nama')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>NIM *</label>
                <input type="text" name="nim" value="{{ old('nim') }}" placeholder="Contoh: 2022310001" required>
                @error('nim')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Angkatan *</label>
                <input type="text" name="angkatan" value="{{ old('angkatan') }}" placeholder="Contoh: 2022" required>
                @error('angkatan')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Alamat *</label>
                <textarea name="alamat" placeholder="Masukkan alamat lengkap Anda" required>{{ old('alamat') }}</textarea>
                @error('alamat')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Nomor WhatsApp *</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="Contoh: 08123456789" required>
                @error('whatsapp')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-primary">🚀 Daftar Sekarang</button>
        </form>

        <div style="text-align:center; margin-top:16px;">
            <a href="{{ route('home') }}" class="btn-secondary">← Kembali</a>
        </div>
    </div>
</div>
@endsection