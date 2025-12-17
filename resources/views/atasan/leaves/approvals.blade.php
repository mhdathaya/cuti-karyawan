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
        <h3 style="margin:0; font-size:16px;">List cuti Persetujuan</h3>
    </div>

    <form method="GET" action="{{ route('atasan.leaves.approvals') }}" class="table-controls">
        <div class="control-group">
            <label for="per_page" style="font-size:12px; color:#6b7280;">Show</label>
            <select id="per_page" name="per_page" onchange="this.form.submit()" style="padding:6px 8px; border:1px solid #e5e7eb; border-radius:6px;">
                @foreach([5,10,25,50,100] as $n)
                    <option value="{{ $n }}" {{ (request('per_page', 10) == $n) ? 'selected' : '' }}>{{ $n }}</option>
                @endforeach
            </select>
            <span style="font-size:12px; color:#6b7280;">entries</span>
        </div>
        <div class="search-group">
            <label for="q" style="font-size:12px; color:#6b7280; margin-right:6px;">Search:</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIP, jabatan, status..." style="border:1px solid #e5e7eb; border-radius:6px; padding:8px 10px; width:260px; max-width:100%;">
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
                <th style="padding:10px; font-size:12px; color:#6b7280;">Approval</th>
            </tr>
            </thead>
            <tbody>
            @php($pageFirst = $requests->firstItem())
            @forelse($requests as $i => $r)
                <tr>
                    <td data-label="#" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $pageFirst + $i }}</td>
                    <td data-label="Tgl Input" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->created_at?->format('j F Y') }}</td>
                    <td data-label="NIK" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ optional($r->employee)->nip }}</td>
                    <td data-label="Nama" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->employee?->user?->name }}</td>
                    <td data-label="Jabatan" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->employee?->position ?? '-' }}</td>
                    <td data-label="Bagian" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->employee?->department ?? '-' }}</td>
                    <td data-label="Tgl Cuti" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->start_date?->format('j F Y') }}</td>
                    <td data-label="Tgl Masuk" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->end_date?->format('j F Y') }}</td>
                    <td data-label="Approval" style="padding:10px; border-bottom:1px solid #f1f5f9;">
                        <div class="action-buttons">
                            <a href="{{ route('atasan.leaves.show', $r) }}" style="background:#3b82f6; color:#fff; text-decoration:none; border-radius:6px; padding:4px 8px; margin-right:4px; display:inline-block;">Detail</a>
                            @if($r->status === 'pending')
                                <form method="POST" action="{{ route('atasan.leaves.approve', $r) }}" style="display:inline">
                                    @csrf
                                    <button type="submit" style="background:#22c55e; color:#fff; border:none; border-radius:6px; padding:4px 8px; cursor:pointer; margin-right:4px;">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('atasan.leaves.reject', $r) }}" style="display:inline">
                                    @csrf
                                    <button type="submit" style="background:#ef4444; color:#fff; border:none; border-radius:6px; padding:4px 8px; cursor:pointer;">Tolak</button>
                                </form>
                            @else
                                <span style="display:inline-block; padding:2px 8px; font-size:11px; border-radius:6px; color:#fff; background:{{ $r->status === 'approved' ? '#22c55e' : '#ef4444' }};">
                                    {{ ucfirst($r->status) }}
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" style="padding:12px; text-align:center;">Belum ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <div style="font-size:12px; color:#64748b;">Menampilkan {{ $requests->firstItem() }} - {{ $requests->lastItem() }} dari {{ $requests->total() }} data</div>
        <div>{{ $requests->links() }}</div>
    </div>
</div>

<style>
.table-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 10px;
    flex-wrap: wrap;
}

.control-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.search-group {
    display: flex;
    align-items: center;
    margin-left: auto;
    flex-wrap: wrap;
    gap: 8px;
}

.table-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    flex-wrap: wrap;
    gap: 12px;
}

.action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    align-items: center;
}

/* Responsive Table Styles */
@media (max-width: 768px) {
    .table-controls {
        flex-direction: column;
        align-items: stretch;
    }
    
    .control-group,
    .search-group {
        width: 100%;
        margin-left: 0;
    }
    
    .search-group input {
        width: 100% !important;
    }
    
    .table-footer {
        flex-direction: column;
        align-items: flex-start;
    }
    
    table {
        display: block;
        width: 100%;
    }
    
    table thead {
        display: none;
    }
    
    table tbody {
        display: block;
        width: 100%;
    }
    
    table tr {
        display: block;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        margin-bottom: 12px;
        padding: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    table td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 10px 0 !important;
        border-bottom: 1px solid #f1f5f9;
        text-align: right;
    }
    
    table td:last-child {
        border-bottom: none;
    }
    
    table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #6b7280;
        text-align: left;
        flex-shrink: 0;
        min-width: 100px;
    }
    
    table td[data-label="Approval"] {
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }
    
    table td[data-label="Approval"]::before {
        align-self: flex-start;
    }
    
    .action-buttons {
        width: 100%;
        justify-content: flex-end;
    }
}

@media (max-width: 480px) {
    table td::before {
        min-width: 80px;
        font-size: 11px;
    }
    
    table td {
        font-size: 13px;
        padding: 8px 0 !important;
    }
    
    .table-controls label,
    .table-controls span {
        font-size: 11px;
    }
    
    .table-footer {
        font-size: 11px;
    }
    
    .action-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .action-buttons a,
    .action-buttons button,
    .action-buttons form {
        width: 100%;
    }
    
    .action-buttons button {
        width: 100%;
    }
}
</style>
@endsection

