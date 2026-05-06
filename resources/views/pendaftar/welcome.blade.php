@extends('layouts.app')
@section('title', 'Pendaftaran Berhasil - HIMATIF UTS')

@push('styles')
<style>
.welcome-success { text-align: center; padding: 8px 0 20px; }
.welcome-success .check-icon { font-size: 56px; margin-bottom: 12px; display: block; }
.welcome-success h2 { font-size: 20px; font-weight: 700; color: #e65c00; margin-bottom: 6px; }
.welcome-success .welcome-msg { font-size: 14px; color: #666; line-height: 1.6; margin-bottom: 20px; }
.data-summary { background: #fff8f0; border: 1.5px solid #ffe0b2; border-radius: 10px; padding: 16px; text-align: left; margin-bottom: 20px; }
.data-title { font-size: 12px; font-weight: 700; text-transform: uppercase; color: #e65c00; margin-bottom: 12px; letter-spacing: 0.5px; }
.data-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #ffe0b2; font-size: 13px; }
.data-row:last-child { border-bottom: none; }
.data-row .key { color: #888; font-weight: 500; }
.data-row .val { color: #333; font-weight: 600; text-align: right; }
.status-badge { display: inline-block; background: #fff3e0; color: #e65c00; padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="content-box">
    <div class="content-header">
        <h1>🎉 Pendaftaran Berhasil!</h1>
        <p>Himpunan Mahasiswa Informatika UTS</p>
    </div>
    <div class="content-body">
        <div class="welcome-success">
            <span class="check-icon">✅</span>
            <h2>Selamat, {{ $pendaftar->nama }}!</h2>
            <p class="welcome-msg">Data pendaftaran Anda telah berhasil kami terima. Tim admin HMIT UTS akan meninjau dan menghubungi Anda melalui WhatsApp.</p>
        </div>

        <div class="data-summary">
            <div class="data-title">📋 Data Pendaftaran Anda</div>
            <div class="data-row">
                <span class="key">Nama Lengkap</span>
                <span class="val">{{ $pendaftar->nama }}</span>
            </div>
            <div class="data-row">
                <span class="key">NIM</span>
                <span class="val">{{ $pendaftar->nim }}</span>
            </div>
            <div class="data-row">
                <span class="key">Angkatan</span>
                <span class="val">{{ $pendaftar->angkatan }}</span>
            </div>
            <div class="data-row">
                <span class="key">Alamat</span>
                <span class="val">{{ $pendaftar->alamat }}</span>
            </div>
            <div class="data-row">
                <span class="key">WhatsApp</span>
                <span class="val">{{ $pendaftar->whatsapp }}</span>
            </div>
            <div class="data-row">
                <span class="key">Status</span>
                <span class="val"><span class="status-badge">⏳ Menunggu Konfirmasi</span></span>
            </div>
        </div>

        <a href="{{ route('home') }}" class="btn-primary" style="text-decoration:none; display:block; text-align:center;">🏠 Kembali ke Beranda</a>
    </div>
</div>
@endsection