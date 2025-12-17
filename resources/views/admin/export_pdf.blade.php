<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Cuti Semua Karyawan</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            margin: 20px; 
            line-height: 1.4;
        }
        h2 { 
            margin: 0 0 15px; 
            color: #333; 
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
        }
        th, td { 
            border: 1px solid #333; 
            padding: 8px; 
            text-align: left; 
            vertical-align: top;
        }
        th { 
            background: #f0f0f0; 
            font-weight: bold; 
            text-align: center;
        }
        .meta { 
            margin-bottom: 20px; 
            padding: 15px; 
            background: #f9f9f9; 
            border: 1px solid #ddd;
        }
        .meta div { 
            margin: 3px 0; 
        }
        .meta strong {
            display: inline-block;
            width: 150px;
        }
        .no-data {
            text-align: center;
            font-style: italic;
            color: #666;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        .print-button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .print-button:hover {
            background: #b91c1c;
        }
        .summary-table {
            margin-bottom: 20px;
        }
        .summary-table th {
            background: #e0f2fe;
        }
        @media print {
            .print-button {
                display: none;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">🖨️ Print / Save as PDF</button>
    
    <h2>Rekap Cuti Semua Karyawan</h2>
    <div class="meta">
        <div><strong>Tanggal Export:</strong> {{ now()->format('d/m/Y H:i') }}</div>
        <div><strong>Total Pengajuan:</strong> {{ $leaves->count() }} pengajuan</div>
        <div><strong>Total Karyawan:</strong> {{ $employeeSummary->count() }} karyawan</div>
        <div><strong>Kuota Sistem:</strong> 2 kali per tahun per karyawan</div>
    </div>

    <!-- Summary Table -->
    <h3>Ringkasan per Karyawan</h3>
    <table class="summary-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>NIP</th>
                <th>Jabatan</th>
                <th>Total Pengajuan</th>
                <th>Disetujui</th>
                <th>Menunggu</th>
                <th>Ditolak</th>
                <th>Sisa Kuota</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employeeSummary as $i => $summary)
            <tr>
                <td style="text-align: center;">{{ $i+1 }}</td>
                <td>{{ $summary['employee']?->user?->name ?? '-' }}</td>
                <td>{{ $summary['employee']?->nip ?? '-' }}</td>
                <td>{{ $summary['employee']?->position ?? '-' }}</td>
                <td style="text-align: center;">{{ $summary['total_leaves'] }}</td>
                <td style="text-align: center;">{{ $summary['approved_leaves'] }}</td>
                <td style="text-align: center;">{{ $summary['pending_leaves'] }}</td>
                <td style="text-align: center;">{{ $summary['rejected_leaves'] }}</td>
                <td style="text-align: center;">{{ max(2 - $summary['approved_leaves'], 0) }} kali</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="no-data">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Detail Table -->
    <h3>Detail Pengajuan Cuti</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Input</th>
                <th>Nama Karyawan</th>
                <th>NIP</th>
                <th>Jabatan</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Hari</th>
                <th>Alasan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaves as $i => $leave)
            <tr>
                <td style="text-align: center;">{{ $i+1 }}</td>
                <td>{{ $leave->created_at->format('d/m/Y') }}</td>
                <td>{{ $leave->employee?->user?->name ?? '-' }}</td>
                <td>{{ $leave->employee?->nip ?? '-' }}</td>
                <td>{{ $leave->employee?->position ?? '-' }}</td>
                <td>{{ optional($leave->start_date)->format('d/m/Y') }}</td>
                <td>{{ optional($leave->end_date)->format('d/m/Y') }}</td>
                <td style="text-align: center;">{{ $leave->days_total }}</td>
                <td>{{ $leave->reason ?? '-' }}</td>
                <td style="text-align: center;">{{ ucfirst($leave->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="no-data">Tidak ada data pengajuan cuti</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
