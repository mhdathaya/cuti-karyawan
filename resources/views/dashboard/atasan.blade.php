@extends('layouts.app', ['title' => 'Beranda'])

@section('content')
<div class="welcome-banner" id="welcome-banner">
    <div class="welcome-left"><span>Selamat Datang,</span> <strong>{{ auth()->user()->name }}</strong></div>
    <button class="welcome-close" type="button" aria-label="Close" id="welcome-close">×</button>
</div>

<div style="display:flex; justify-content:flex-start; gap:8px; align-items:center; margin:10px 0 4px;">
    <div style="color:#6b7280;">Beranda</div>
    <div style="flex:1"></div>
    <button type="button" id="btn-profile" style="background:#234783; color:#fff; border:none; border-radius:6px; padding:6px 10px;">Ubah Profil</button>
    <button type="button" id="btn-password" style="background:#234783; color:#fff; border:none; border-radius:6px; padding:6px 10px;">Ubah Kata Sandi</button>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:12px; margin:12px 0;">
    <div class="card" style="border-left:4px solid #ef4444;">
        <div>Cuti Pending</div>
        <div style="font-size:24px; font-weight:700;">{{ $pendingLeaves ?? 0 }}</div>
    </div>
    <div class="card" style="border-left:4px solid #22c55e;">
        <div>Cuti Disetujui</div>
        <div style="font-size:24px; font-weight:700;">{{ $approvedLeaves ?? 0 }}</div>
    </div>
    <div class="card" style="border-left:4px solid #f59e0b;">
        <div>Cuti Ditolak</div>
        <div style="font-size:24px; font-weight:700;">{{ $rejectedLeaves ?? 0 }}</div>
    </div>
    <div class="card" style="border-left:4px solid #3b82f6;">
        <div>Total Cuti</div>
        <div style="font-size:24px; font-weight:700;">{{ $totalLeaves ?? 0 }}</div>
    </div>
</div>

<div class="card">
<div style="display:flex; flex-direction:column; align-items:flex-start; margin-bottom:10px; gap:8px;">
    <div><strong>Pengajuan Cuti Pending</strong></div>
</div>

<form method="GET" action="{{ route('atasan.dashboard') }}" style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:8px;">
    <div>
        <label for="per_page" style="font-size:12px; color:#64748b;">Show</label>
        <select id="per_page" name="per_page" onchange="this.form.submit()" style="margin-left:6px; padding:6px 8px; border:1px solid #e5e7eb; border-radius:6px;">
            @foreach([5,10,25,50,100] as $n)
                <option value="{{ $n }}" {{ ($perPage ?? 10) == $n ? 'selected' : '' }}>{{ $n }}</option>
            @endforeach
        </select>
        <span style="margin-left:6px; font-size:12px; color:#64748b;">entries</span>
    </div>
    <div>
        <label for="q" style="font-size:12px; color:#64748b; margin-right:6px;">Search:</label>
        <input id="q" type="search" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama, NIP, jabatan..." style="padding:6px 10px; border:1px solid #e5e7eb; border-radius:6px; width:260px;">
        <button type="submit" style="display:none">Go</button>
    </div>
</form>

    <div style="overflow:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
            <tr>
                <th style="text-align:left; border-bottom:1px solid #e5e7eb; padding:8px;">Nama</th>
                <th style="text-align:left; border-bottom:1px solid #e5e7eb; padding:8px;">NIP</th>
                <th style="text-align:left; border-bottom:1px solid #e5e7eb; padding:8px;">Jabatan</th>
                <th style="text-align:left; border-bottom:1px solid #e5e7eb; padding:8px;">Bagian</th>
                <th style="text-align:left; border-bottom:1px solid #e5e7eb; padding:8px;">Tgl Cuti</th>
                <th style="text-align:left; border-bottom:1px solid #e5e7eb; padding:8px;">Tgl Masuk</th>
                <th style="text-align:left; border-bottom:1px solid #e5e7eb; padding:8px;">Opsi</th>
            </tr>
            </thead>
            <tbody>
            @forelse(($requests ?? []) as $r)
                <tr>
                    <td style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ $r->employee?->user?->name }}</td>
                    <td style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ optional($r->employee)->nip ?? '-' }}</td>
                    <td style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ optional($r->employee)->position ?? '-' }}</td>
                    <td style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ optional($r->employee)->department ?? '-' }}</td>
                    <td style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ $r->start_date?->format('j F Y') }}</td>
                    <td style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ $r->end_date?->format('j F Y') }}</td>
                    <td style="padding:8px; border-bottom:1px solid #f1f5f9;">
                        <a href="{{ route('atasan.leaves.show', $r) }}" style="background:#3b82f6; color:#fff; text-decoration:none; border-radius:6px; padding:4px 8px;">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="padding:12px; text-align:center;">Belum ada pengajuan cuti pending</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
        <div style="font-size:12px; color:#64748b;">
            Menampilkan {{ ($requests->firstItem() ?? 0) }} - {{ ($requests->lastItem() ?? 0) }} dari {{ $requests->total() ?? 0 }} data
        </div>
        <div>
            {{ $requests->links() }}
        </div>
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
                    <div class="field"><label class="label">Username</label><input class="input" type="text" name="username" value="{{ auth()->user()->username }}" required></div>
                    <div class="field"><label class="label">Nip</label><input class="input" type="text" name="nip" value="{{ optional(auth()->user()->employee)->nip }}"></div>
                    <div class="field"><label class="label">Nama</label><input class="input" type="text" name="name" value="{{ auth()->user()->name }}" required></div>
                    <div class="field"><label class="label">Jabatan</label><input class="input" type="text" name="position" value="{{ optional(auth()->user()->employee)->position }}"></div>
                    <div class="field"><label class="label">Bagian</label><input class="input" type="text" name="department" value="{{ optional(auth()->user()->employee)->department }}"></div>
                </div>
                <div>
                    <div class="field"><label class="label">Email</label><input class="input" type="email" name="email" value="{{ auth()->user()->email }}"></div>
                    <div class="field">
                        <label class="label">Photo</label>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <img src="{{ auth()->user()->photo_path ? asset('storage/' . auth()->user()->photo_path) : 'https://via.placeholder.com/64x64?text=+' }}" alt="preview" id="avatar-preview" style="width:64px; height:64px; border-radius:6px; object-fit:cover; border:1px solid #e5e7eb;">
                            <input type="file" name="photo" accept="image/*" onchange="document.getElementById('avatar-preview').src = window.URL.createObjectURL(this.files[0])" class="input" style="padding:6px;">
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
    const welcomeClose = document.getElementById('welcome-close');
    const welcomeBanner = document.getElementById('welcome-banner');
    if (welcomeClose && welcomeBanner) welcomeClose.addEventListener('click', () => welcomeBanner.style.display = 'none');

    const modalProfile = document.getElementById('modal-profile');
    const modalPassword = document.getElementById('modal-password');
    const btnProfile = document.getElementById('btn-profile');
    const btnPassword = document.getElementById('btn-password');
    if (btnProfile) btnProfile.addEventListener('click', () => modalProfile.classList.add('open'));
    if (btnPassword) btnPassword.addEventListener('click', () => modalPassword.classList.add('open'));
    document.querySelectorAll('[data-close="modal-profile"]').forEach(el => el.addEventListener('click', () => modalProfile.classList.remove('open')));
    document.querySelectorAll('[data-close="modal-password"]').forEach(el => el.addEventListener('click', () => modalPassword.classList.remove('open')));
</script>
@endsection

