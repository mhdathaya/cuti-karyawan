@extends('layouts.app')

@section('content')
<div class="card" style="max-width:860px; margin:0 auto;">
    <h3 style="margin:0 0 12px;">Detail Karyawan</h3>
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
        <div><strong>Nama</strong><div>{{ $user->name }}</div></div>
        <div><strong>Username</strong><div>{{ $user->username }}</div></div>
        <div><strong>NIP</strong><div>{{ optional($user->employee)->nip ?? '-' }}</div></div>
        <div><strong>Jabatan</strong><div>{{ optional($user->employee)->position ?? '-' }}</div></div>
        <div><strong>Bagian</strong><div>{{ optional($user->employee)->department ?? '-' }}</div></div>
        <div><strong>Email</strong><div>{{ $user->email ?? '-' }}</div></div>
        <div><strong>Tanggal Masuk</strong><div>{{ optional($user->employee)->join_date ?? '-' }}</div></div>
        <div><strong>Kuota Tahunan</strong><div>2 kali per tahun</div></div>
        <div><strong>Sisa Cuti Tahun {{ now()->year }}</strong><div>{{ max(2 - (optional($user->employee)->leaveRequests()->where('status','approved')->whereYear('start_date', now()->year)->count() ?? 0), 0) }} kali</div></div>
    </div>
    <div style="margin-top:14px; display:flex; gap:8px; justify-content:flex-end;">
        <a href="{{ route('admin.employees.edit', $user) }}" id="btn-open-modal">Edit</a>
        <a href="{{ route('admin.employees.index') }}" style="background:#e5e7eb; color:#111827; text-decoration:none; border-radius:8px; padding:8px 12px;">Kembali</a>
    </div>
</div>
@endsection


