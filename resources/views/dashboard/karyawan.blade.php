@extends('layouts.app', ['title' => 'Beranda'])

@php($user = auth()->user())
@php($employee = optional($user)->employee)
@php($latestLeave = $employee ? $employee->leaveRequests()->latest()->first() : null)
@php($pendingCount = $employee ? $employee->leaveRequests()->where('status','pending')->count() : 0)
@php($historyCount = $employee ? $employee->leaveRequests()->count() : 0)

@section('content')
<div class="welcome-banner" id="welcome-banner">
    <div class="welcome-left"><span>Selamat Datang,</span> <strong>{{ $user->name }}</strong></div>
    <div></div>
</div>
<div style="margin:8px 0 12px; display:flex; gap:8px; justify-content:flex-end;">
    <button class="welcome-close" type="button" aria-label="Ubah Profil" id="btn-profile" style="background:#234783; border-radius:6px; padding:6px 10px;">Ubah Profil</button>
    <button class="welcome-close" type="button" aria-label="Ubah Kata Sandi" id="btn-password" style="background:#234783; border-radius:6px; padding:6px 10px;">Ubah Kata Sandi</button>
</div>

<div style="margin:12px 0; color:#6b7280;">Beranda</div>

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:12px;">
    <div class="card" style="border-left:4px solid #22c55e;">
        <div style="font-size:12px; color:#64748b;">Status Cuti</div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div style="font-weight:700;">{{ $latestLeave?->status === 'approved' ? 'Cuti Disetujui' : ($latestLeave?->status === 'rejected' ? 'Cuti Ditolak' : 'Belum Ada / Menunggu') }}</div>
            </div>
            <div style="font-size:22px;">👤</div>
        </div>
    </div>
    <div class="card" style="border-left:4px solid #3b82f6;">
        <div style="font-size:12px; color:#64748b;">History Cuti</div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-weight:700;">{{ $historyCount }} list Cuti</div>
            <div style="font-size:22px;">👤</div>
        </div>
    </div>
    <div class="card" style="border-left:4px solid #f59e0b;">
        <div style="font-size:12px; color:#64748b;">Approval Cuti</div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div style="font-weight:700;">{{ $pendingCount }} Menunggu</div>
            <div style="font-size:22px;">👥</div>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr; gap:12px; margin-top:12px;">
    <div class="card">
        <div style="font-weight:600; margin-bottom:8px;">Status Cuti</div>
        @if($latestLeave)
            <ul style="margin:0; padding-left:16px; line-height:1.8;">
                <li>Tanggal: {{ $latestLeave->start_date?->format('j-n-Y') }} s/d {{ $latestLeave->end_date?->format('j-n-Y') }}</li>
                <li>Keterangan: {{ $latestLeave->reason ?? '-' }}</li>
                <li>Ambil Cuti: {{ $latestLeave->days_total }} hari</li>
                <li>Sisa Cuti: {{ max(2 - ($employee->leaveRequests()->where('status','approved')->whereYear('start_date', now()->year)->count()), 0) }} kali</li>
                <li>Status: <span style="display:inline-block; padding:2px 8px; font-size:11px; border-radius:6px; background:#eef2ff;">{{ ucfirst($latestLeave->status) }}</span></li>
            </ul>
        @else
            <div style="color:#64748b;">Belum ada pengajuan cuti.</div>
        @endif
    </div>
    </div>

<!-- Profile Modal -->
<div id="modal-profile" class="modal" aria-hidden="true">
    <div class="modal-card" style="max-width:680px;">
        <h3 style="margin-top:0;">Ubah Profil</h3>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid-2">
                <div>
                    <div class="field"><label class="label">Username</label><input class="input" type="text" name="username" value="{{ $user->username }}" required></div>
                    <div class="field"><label class="label">Nip</label><input class="input" type="text" name="nip" value="{{ optional($employee)->nip }}"></div>
                    <div class="field"><label class="label">Nama</label><input class="input" type="text" name="name" value="{{ $user->name }}" required></div>
                    <div class="field"><label class="label">Jabatan</label><input class="input" type="text" name="position" value="{{ optional($employee)->position }}"></div>
                    <div class="field"><label class="label">Bagian</label><input class="input" type="text" name="department" value="{{ optional($employee)->department }}"></div>
                </div>
                <div>
                    <div class="field"><label class="label">Email</label><input class="input" type="email" name="email" value="{{ $user->email }}"></div>
                    <div class="field">
                        <label class="label">Photo</label>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <img src="{{ $user->photo_path ? asset('storage/' . $user->photo_path) : 'https://via.placeholder.com/64x64?text=+' }}" alt="preview" id="avatar-preview-karyawan" style="width:64px; height:64px; border-radius:6px; object-fit:cover; border:1px solid #e5e7eb;">
                            <input type="file" name="photo" accept="image/*" onchange="document.getElementById('avatar-preview-karyawan').src = window.URL.createObjectURL(this.files[0])" class="input" style="padding:6px;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="actions">
                <button class="btn-primary" type="submit">Simpan Perubahan</button>
                <button class="btn-secondary" type="button" data-close="modal-profile">Tutup</button>
            </div>
        </form>
    </div>
    </div>

<!-- Password Modal -->
<div id="modal-password" class="modal" aria-hidden="true">
    <div class="modal-card" style="max-width:600px;">
        <h3 style="margin-top:0;">Ubah Kata Sandi</h3>
        <form method="POST" action="{{ route('password.update') }}">
    @csrf
            <div class="field">
                <label class="label">Kata sandi saat ini</label>
                <input class="input" type="password" name="current_password" required>
            </div>
            <div class="grid-2">
                <div class="field">
                    <label class="label">Kata sandi baru</label>
                    <input class="input" type="password" name="password" required>
                </div>
                <div class="field">
                    <label class="label">Ulangi kata sandi baru</label>
                    <input class="input" type="password" name="password_confirmation" required>
                </div>
            </div>
            <div class="actions">
                <button class="btn-primary" type="submit">Simpan</button>
                <button class="btn-secondary" type="button" data-close="modal-password">Tutup</button>
            </div>
</form>
    </div>
    </div>

<style>
    .modal { position: fixed; inset: 0; display:none; align-items:center; justify-content:center; background: rgba(0,0,0,.45); z-index:50; }
    .modal.open { display:flex; }
    .modal-card { width:min(900px, 96vw); background:#e5e5e5; border-radius:12px; padding:16px; }
    .grid-2 { display:grid; grid-template-columns: 1fr 1fr; gap:16px; }
    .field { margin-bottom:10px; }
    .label { font-size:12px; margin-bottom:6px; display:block; color:#374151; }
    .input, .select { width:100%; padding:8px 10px; border-radius:6px; border:1px solid #cbd5e1; background:#fff; }
    .actions { display:flex; gap:12px; margin-top:12px; }
    .btn-primary { background:#1d4ed8; color:#fff; border:none; padding:10px 14px; border-radius:8px; }
    .btn-secondary { background:#6b7280; color:#fff; border:none; padding:10px 14px; border-radius:8px; }
</style>

<script>
    (function(){
        const modalProfile = document.getElementById('modal-profile');
        const modalPassword = document.getElementById('modal-password');
        const btnProfile = document.getElementById('btn-profile');
        const btnPassword = document.getElementById('btn-password');
        if (btnProfile) btnProfile.addEventListener('click', () => modalProfile.classList.add('open'));
        if (btnPassword) btnPassword.addEventListener('click', () => modalPassword.classList.add('open'));
        document.querySelectorAll('[data-close="modal-profile"]').forEach(el => el.addEventListener('click', () => modalProfile.classList.remove('open')));
        document.querySelectorAll('[data-close="modal-password"]').forEach(el => el.addEventListener('click', () => modalPassword.classList.remove('open')));
    })();
</script>
@endsection
