@extends('layouts.app')

@section('content')
<div class="card" style="max-width:860px; margin:0 auto;">
    <h3 style="margin:0 0 14px; font-size:18px;">Edit Karyawan</h3>

    @if($errors->any())
        <div style="background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; padding:10px 12px; border-radius:8px; margin-bottom:12px;">
            <ul style="margin:0 0 0 14px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.employees.update', $user) }}" style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
        @csrf
        @method('PUT')
        <div>
            <label>Nama</label>
            <input name="name" value="{{ old('name', $user->name) }}" required style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
        </div>
        <div>
            <label>Username</label>
            <input name="username" value="{{ old('username', $user->username) }}" required style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
        </div>
        <div>
            <label>Role</label>
            <select name="role" required style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
                <option value="karyawan" {{ old('role', $user->role) === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="atasan" {{ old('role', $user->role) === 'atasan' ? 'selected' : '' }}>Atasan/Kepala Bidang</option>
            </select>
        </div>
        <div>
            <label>NIP</label>
            <input name="nip" value="{{ old('nip', optional($user->employee)->nip) }}" style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
        </div>
        <div>
            <label>Jabatan</label>
            <input name="position" value="{{ old('position', optional($user->employee)->position) }}" style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
        </div>
        <div>
            <label>Bagian</label>
            <input name="department" value="{{ old('department', optional($user->employee)->department) }}" style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
        </div>
        <div>
            <label>Tanggal Masuk</label>
            <input type="date" name="join_date" value="{{ old('join_date', optional($user->employee)->join_date) }}" style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
        </div>
        <div>
            <label>Kuota Tahunan</label>
            <input type="text" value="2 kali per tahun" readonly style="width:100%; padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px; background:#f9f9f9;">
        </div>

        <div style="grid-column:1 / -1; display:flex; gap:8px; justify-content:flex-end; margin-top:8px;">
            <a href="{{ route('admin.employees.index') }}" style="background:#e5e7eb; color:#111827; text-decoration:none; border-radius:8px; padding:8px 12px;">Batal</a>
            <button type="submit" id="btn-open-modal">Simpan</button>
        </div>
    </form>
</div>
@endsection


