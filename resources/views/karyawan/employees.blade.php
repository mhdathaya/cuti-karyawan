@extends('layouts.app', ['title' => 'List Karyawan'])

@section('content')
<div class="welcome-banner">
    <div class="welcome-left">List Karyawan</div>
    <div></div>
    </div>

<div class="card" style="margin-top:12px;">
    <form method="GET" action="{{ route('karyawan.employees') }}" style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:10px;">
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
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, username, NIP, jabatan..." style="border:1px solid #e5e7eb; border-radius:6px; padding:8px 10px; width:260px;">
            <button type="submit" style="display:none">Go</button>
        </div>
    </form>

    <div style="overflow:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f3f4f6; text-align:left;">
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Nama</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">NIP</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Jabatan</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Bagian</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Username</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $u->name }}</td>
                        <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ optional($u->employee)->nip ?? '-' }}</td>
                        <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ optional($u->employee)->position ?? '-' }}</td>
                        <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ optional($u->employee)->department ?? '-' }}</td>
                        <td style="padding:10px; border-bottom:1px solid #f1f5f9;">{{ $u->username }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:12px; text-align:center;">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
        <div style="font-size:12px; color:#64748b;">Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} data</div>
        <div>{{ $users->links() }}</div>
    </div>
</div>
<style>
@media (max-width: 720px) {
    table thead { display:none; }
    table tr { display:block; border-bottom:1px solid #e5e7eb; margin-bottom:8px; }
    table td { display:flex; justify-content:space-between; gap:10px; }
    table td::before { content: attr(data-label); font-weight:600; color:#6b7280; }
}
</style>
@endsection


