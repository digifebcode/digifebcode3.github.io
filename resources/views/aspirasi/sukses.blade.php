@extends('layouts.app')
@section('title', 'Aspirasi Terkirim - HIMATIF UTS')

@section('content')
<div class="content-box">
    <div class="content-header">
        <h1>💬 Aspirasi</h1>
        <p>Himpunan Mahasiswa Informatika UTS</p>
    </div>
    <div class="content-body" style="text-align:center; padding: 40px 28px;">
        <div style="font-size:56px; margin-bottom:16px;">📨</div>
        <h2 style="font-size:20px; font-weight:700; color:#e65c00; margin-bottom:10px;">Aspirasi Berhasil Dikirim!</h2>
        <p style="font-size:14px; color:#666; line-height:1.7; margin-bottom:28px;">
            Terima kasih telah menyampaikan aspirasi Anda. Masukan Anda sangat berarti bagi perkembangan HIMATIF UTS.
        </p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <a href="{{ route('aspirasi.form') }}" class="btn-secondary">💬 Kirim Lagi</a>
            <a href="{{ route('home') }}" class="btn-primary" style="text-decoration:none; display:inline-block; width:auto;">🏠 Beranda</a>
        </div>
    </div>
</div>
@endsection