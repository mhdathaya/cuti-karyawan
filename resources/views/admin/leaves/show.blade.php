@extends('layouts.app')

@section('content')
<div class="card" style="max-width:860px; margin:0 auto;">
    <h3 style="margin:0 0 12px;">Detail Pengajuan Cuti</h3>
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
        <div><strong>Nama</strong><div>{{ $leave->employee?->user?->name }}</div></div>
        <div><strong>NIP</strong><div>{{ $leave->employee?->nip }}</div></div>
        <div><strong>Jabatan</strong><div>{{ $leave->employee?->position ?? '-' }}</div></div>
        <div><strong>Bagian</strong><div>{{ $leave->employee?->department ?? '-' }}</div></div>
        <div><strong>Tanggal Cuti</strong><div>{{ $leave->start_date?->format('j F Y') }}</div></div>
        <div><strong>Tanggal Masuk</strong><div>{{ $leave->end_date?->format('j F Y') }}</div></div>
        <div><strong>Hari</strong><div>{{ $leave->days_total }}</div></div>
        <div><strong>Sisa Cuti Tahun {{ now()->year }}</strong><div>{{ max(2 - ($leave->employee->leaveRequests()->where('status','approved')->whereYear('start_date', now()->year)->count()), 0) }} kali</div></div>
        <div><strong>Status</strong><div>{{ ucfirst($leave->status) }}</div></div>
        <div style="grid-column:1 / -1;"><strong>Keterangan</strong><div>{{ $leave->reason ?? '-' }}</div></div>
    </div>
    <div style="margin-top:14px; display:flex; gap:8px; justify-content:flex-end;">
        <a href="{{ route('admin.leaves.index') }}" style="background:#e5e7eb; color:#111827; text-decoration:none; border-radius:8px; padding:8px 12px;">Kembali</a>
    </div>
</div>
@endsection


