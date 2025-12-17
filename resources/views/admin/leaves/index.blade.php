@extends('layouts.app')

@section('content')
<div class="card" style="margin-bottom:16px;">
    <div class="welcome-banner">
        <div class="welcome-left">Selamat Datang, {{ auth()->user()->name }}</div>
        <div></div>
    </div>
</div>

<div class="card">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
        <h3 style="margin:0; font-size:16px;">List cuti karyawan</h3>
    </div>

    <form method="GET" action="{{ route('admin.leaves.index') }}" style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:10px;">
        <div>
            <label for="per_page" style="font-size:12px; color:#6b7280;">Show</label>
            <select id="per_page" name="per_page" onchange="this.form.submit()" style="padding:6px 8px; border:1px solid #e5e7eb; border-radius:6px;">
                @foreach([5,10,25,50,100] as $n)
                    <option value="{{ $n }}" {{ (request('per_page', 10) == $n) ? 'selected' : '' }}>{{ $n }}</option>
                @endforeach
            </select>
            <span style="font-size:12px; color:#6b7280;">entries</span>
        </div>
        <div style="margin-left:auto;">
            <label for="q" style="font-size:12px; color:#6b7280; margin-right:6px;">Search:</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIP, jabatan, status..." style="border:1px solid #e5e7eb; border-radius:6px; padding:8px 10px; width:260px;">
            <button type="submit" style="display:none">Go</button>
        </div>
    </form>

    <div style="overflow:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
            <tr style="background:#f3f4f6; text-align:left;">
                <th style="padding:10px; font-size:12px; color:#6b7280; width:40px;">#</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Tgl Input</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">NIK</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Nama</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Jabatan</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Bagian</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Tgl cuti</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Tgl Masuk</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Sisa Cuti</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Status</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Opsi</th>
            </tr>
            </thead>
            <tbody>
            @php($pageFirst = $requests->firstItem())
            @forelse($requests as $i => $r)
                <tr>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $pageFirst + $i }}</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->created_at?->format('j F Y') }}</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ optional($r->employee)->nip }}</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->employee?->user?->name }}</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->employee?->position ?? '-' }}</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->employee?->department ?? '-' }}</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->start_date?->format('j F Y') }}</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->end_date?->format('j F Y') }}</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ max(2 - ($r->employee->leaveRequests()->where('status','approved')->whereYear('start_date', now()->year)->count()), 0) }} kali</td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">
                        @php($color = $r->status === 'approved' ? '#22c55e' : ($r->status === 'rejected' ? '#ef4444' : '#64748b'))
                        <span style="display:inline-block; padding:2px 8px; font-size:11px; border-radius:6px; color:#fff; background:{{ $color }};">
                            {{ ucfirst($r->status ?? 'pending') }}
                        </span>
                    </td>
                    <td style="padding:10px; border-bottom:1px solid #f1f5f9;">
                        <a href="{{ route('admin.leaves.show', $r) }}" style="background:#3b82f6; color:#fff; text-decoration:none; border-radius:6px; padding:4px 8px;">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="11" style="padding:12px; text-align:center;">Belum ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
        <div style="font-size:12px; color:#64748b;">Menampilkan {{ $requests->firstItem() }} - {{ $requests->lastItem() }} dari {{ $requests->total() }} data</div>
        <div>{{ $requests->links() }}</div>
    </div>
</div>
@endsection


