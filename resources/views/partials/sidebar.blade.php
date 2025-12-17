<aside id="app-sidebar" class="sidebar">
    <div class="logo" style="justify-content:space-between; align-items:center;">
        <div style="display:flex; align-items:center; gap:10px;">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <div class="brand-title">
                <div class="name">E - CUTI</div>
                <div class="sub">DISKOMINFO<br>BENER MERIAH</div>
            </div>
        </div>
        <button type="button" id="btn-close-sidebar" style="display:none; background:transparent; border:none; color:#fff; font-size:22px; line-height:1;">×</button>
    </div>
    <nav class="nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('atasan.dashboard') ? 'active' : '' }}">
            <span class="icon">🏠</span>
            <span>Beranda</span>
        </a>

        @php($role = auth()->user()->role ?? null)
        @if($role === 'admin')
            <div class="section">ADMIN</div>
            <a href="{{ route('admin.employees.index') }}" class="{{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                <span class="icon">👥</span>
                <span>Karyawan</span>
            </a>
            <a href="{{ route('admin.leaves.index') }}" class="{{ request()->routeIs('admin.leaves.*') ? 'active' : '' }}">
                <span class="icon">📋</span>
                <span>List Cuti</span>
            </a>
            <a href="{{ route('admin.leaves.approvals') }}" class="{{ request()->routeIs('admin.leaves.approvals') ? 'active' : '' }}">
                <span class="icon">✅</span>
                <span>Approval</span>
            </a>
        @elseif($role === 'atasan')
            <div class="section">ATASAN</div>
            <a href="{{ route('atasan.leaves.form') }}" class="{{ request()->routeIs('atasan.leaves.form') ? 'active' : '' }}">
                <span class="icon">📝</span>
                <span>Input Cuti</span>
            </a>
            <a href="{{ route('atasan.leaves.history') }}" class="{{ request()->routeIs('atasan.leaves.history') ? 'active' : '' }}">
                <span class="icon">⏱️</span>
                <span>History</span>
            </a>
            <a href="{{ route('atasan.leaves.index') }}" class="{{ request()->routeIs('atasan.leaves.index') && !request()->routeIs('atasan.leaves.form') && !request()->routeIs('atasan.leaves.history') ? 'active' : '' }}">
                <span class="icon">📋</span>
                <span>List Cuti</span>
            </a>
            <a href="{{ route('atasan.leaves.approvals') }}" class="{{ request()->routeIs('atasan.leaves.approvals') ? 'active' : '' }}">
                <span class="icon">✅</span>
                <span>Approval</span>
            </a>
        @else
            <div class="section">SDM</div>
            <a href="{{ route('karyawan.leave.form') }}" class="{{ request()->routeIs('karyawan.leave.*') ? 'active' : '' }}">
                <span class="icon">📝</span>
                <span>Input Cuti</span>
            </a>
            <a href="{{ route('karyawan.employees') }}" class="{{ request()->routeIs('karyawan.employees') ? 'active' : '' }}">
                <span class="icon">👥</span>
                <span>List Karyawan</span>
            </a>
            <a href="{{ route('karyawan.history') }}" class="{{ request()->routeIs('karyawan.history') ? 'active' : '' }}">
                <span class="icon">⏱️</span>
                <span>History</span>
            </a>
        @endif
    </nav>
    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</aside> 