@extends('layouts.admin')
@section('title', 'Daftar Aspirasi - Admin HIMATIF')

@section('content')
<div class="page-title">💬 Daftar Aspirasi Mahasiswa</div>

<div class="card">
    <div class="card-header">Total Aspirasi: {{ $aspirasis->count() }}</div>
    <div class="card-body">
        @if($aspirasis->isEmpty())
            <div class="empty-state">
                <div class="icon">📭</div>
                <p>Belum ada aspirasi yang masuk.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pengirim</th>
                        <th>Isi Aspirasi</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aspirasis as $index => $a)
                    <tr>
                        <td style="color:#aaa">{{ $index + 1 }}</td>
                        <td><strong>{{ $a->nama_pengirim }}</strong></td>
                        <td style="max-width:400px; line-height:1.6;">{{ $a->isi_aspirasi }}</td>
                        <td style="white-space:nowrap; color:#aaa; font-size:12px;">
                            {{ $a->created_at->format('d M Y') }}<br>
                            {{ $a->created_at->format('H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<div style="margin-top:14px; padding:12px 16px; background:#fff8f0; border-radius:8px; border-left:4px solid #ffe0b2; font-size:12px; color:#888;">
    ℹ️ Admin hanya dapat melihat aspirasi. Tidak ada aksi yang tersedia.
</div>
@endsection