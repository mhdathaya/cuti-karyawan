@extends('layouts.app', ['title' => 'History Cuti'])

@section('content')
<div class="welcome-banner">
    <div class="welcome-left">History Cuti</div>
</div>

<div class="card" style="margin-top:12px;">
    <form method="GET" action="{{ route('atasan.leaves.history') }}" class="table-controls">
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
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari alasan/status..." style="border:1px solid #e5e7eb; border-radius:6px; padding:8px 10px; width:260px; max-width:100%;">
            <button type="submit" style="display:none">Go</button>
        </div>
    </form>

    <div style="overflow:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
            <tr style="background:#f3f4f6; text-align:left;">
                <th style="padding:10px; font-size:12px; color:#6b7280;">Tgl Input</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Tanggal Cuti</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Tanggal Masuk</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Hari</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Status</th>
                <th style="padding:10px; font-size:12px; color:#6b7280;">Keterangan</th>
            </tr>
            </thead>
            <tbody>
            @forelse($requests as $r)
                <tr>
                    <td data-label="Tgl Input" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->created_at?->format('j F Y') }}</td>
                    <td data-label="Tanggal Cuti" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->start_date?->format('j F Y') }}</td>
                    <td data-label="Tanggal Masuk" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->end_date?->format('j F Y') }}</td>
                    <td data-label="Hari" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->days_total }}</td>
                    <td data-label="Status" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ ucfirst($r->status) }}</td>
                    <td data-label="Keterangan" style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $r->reason ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="padding:12px; text-align:center;">Belum ada data</td></tr>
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
}
</style>
@endsection

