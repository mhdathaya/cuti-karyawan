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
        <h3 style="margin:0; font-size:16px;">List karyawan</h3>
    </div>

    <form method="GET" action="{{ route('admin.employees.index') }}" style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:10px;">
        <div>
            <label for="per_page" style="font-size:12px; color:#6b7280;">Show</label>
            <select id="per_page" name="per_page" onchange="this.form.submit()" style="padding:6px 8px; border:1px solid #e5e7eb; border-radius:6px;">
                @foreach([5,10,25,50,100] as $n)
                    <option value="{{ $n }}" {{ ($perPage ?? 10) == $n ? 'selected' : '' }}>{{ $n }}</option>
                @endforeach
            </select>
            <span style="font-size:12px; color:#6b7280;">entries</span>
        </div>
        <div style="margin-left:auto;">
            <label for="q" style="font-size:12px; color:#6b7280; margin-right:6px;">Search:</label>
            <input id="q" type="search" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama, username, NIP, jabatan..." style="border:1px solid #e5e7eb; border-radius:6px; padding:8px 10px; width:260px;">
            <button type="submit" style="display:none">Go</button>
        </div>
    </form>

    <div style="overflow:auto;">
        <table id="employees-table" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f3f4f6; text-align:left;">
                    <th style="padding:10px; font-size:12px; color:#6b7280; width:40px;">#</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Nama</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">NIP</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Jabatan</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Bagian</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Username</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Sisa Cuti</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Status</th>
                    <th style="padding:10px; font-size:12px; color:#6b7280;">Opsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                    <tr data-row style="border-top:1px solid #e5e7eb;">
                        <td style="padding:10px; font-size:12px; color:#6b7280;">{{ $users->firstItem() + $i }}</td>
                        <td style="padding:10px;">{{ $user->name }}</td>
                        <td style="padding:10px;">{{ optional($user->employee)->nip ?? '-' }}</td>
                        <td style="padding:10px;">{{ optional($user->employee)->position ?? '-' }}</td>
                        <td style="padding:10px;">{{ optional($user->employee)->department ?? '-' }}</td>
                        <td style="padding:10px;">{{ $user->username }}</td>
                        <td style="padding:10px;">{{ max(2 - (optional($user->employee)->leaveRequests()->where('status','approved')->whereYear('start_date', now()->year)->count() ?? 0), 0) }} kali</td>
                        <td style="padding:10px;">
                            <span style="display:inline-block; padding:2px 8px; font-size:11px; border-radius:6px; background:#eef2ff; color:#374151;">Aktif</span>
                        </td>
                        <td style="padding:10px; display:flex; gap:6px;">
                            <a href="{{ route('admin.employees.edit', $user) }}" style="background:#22c55e; color:#fff; text-decoration:none; border-radius:6px; padding:6px 10px;">Edit</a>
                            @if($user->employee)
                                <form method="POST" action="{{ route('admin.employees.destroy', $user->employee) }}" onsubmit="return confirm('Hapus karyawan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#ef4444; color:#fff; border:none; border-radius:6px; padding:6px 10px; cursor:pointer;">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="padding:16px; text-align:center; color:#6b7280;">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:12px; display:flex; justify-content:space-between; align-items:center;">
        <div style="font-size:12px; color:#64748b;">Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} data</div>
        <div>{{ $users->links() }}</div>
    </div>
</div>

<script></script>
@endsection


