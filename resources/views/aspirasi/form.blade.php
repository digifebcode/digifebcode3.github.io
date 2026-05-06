@extends('layouts.app')
@section('title', 'Form Aspirasi - HIMATIF UTS')

@section('content')
<div class="content-box">
    <div class="content-header">
        <h1>💬 Form Aspirasi</h1>
        <p>Sampaikan aspirasi Anda untuk kemajuan himpunan</p>
    </div>
    <div class="content-body">
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    ⚠️ {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('aspirasi.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Pengirim *</label>
                <input type="text" name="nama_pengirim" value="{{ old('nama_pengirim') }}" placeholder="Masukkan nama Anda" required>
                @error('nama_pengirim')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Isi Aspirasi *</label>
                <textarea name="isi_aspirasi" rows="5" placeholder="Tuliskan aspirasi, saran, atau masukan Anda di sini..." required>{{ old('isi_aspirasi') }}</textarea>
                @error('isi_aspirasi')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-primary">📤 Kirim Aspirasi</button>
        </form>

        <div style="text-align:center; margin-top:16px;">
            <a href="{{ route('home') }}" class="btn-secondary">← Kembali</a>
        </div>
    </div>
</div>
@endsection