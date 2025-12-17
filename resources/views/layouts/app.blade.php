<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'E-Cuti' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial; background:#f6f7fb; color:#1f2937; }
        .layout { display:flex; min-height:100vh; }
        .sidebar { width:260px; background:linear-gradient(180deg, #2c6bd9 0%, #1b4fb4 40%, #17469f 100%); color:#fff; display:flex; flex-direction:column; }
        .sidebar .logo { display:flex; align-items:center; gap:10px; padding:16px; }
        .sidebar .logo img { width:40px; height:40px; object-fit:contain; }
        .brand-title { line-height:1.1; }
        .brand-title .name { font-weight:800; letter-spacing:2px; font-size:18px; }
        #btn-open-modal {
  background: linear-gradient(90deg, #234783 0%, #3F7FE9 100%);
  color: #fff;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  cursor: pointer;
  transition: opacity 0.3s ease;
}

#btn-open-modal:hover {
  opacity: 0.85; /* efek hover halus */
}     .brand-title .sub { font-size:11px; opacity:.9; }
        .nav { padding:8px 0; flex:1; overflow:auto; }
        .section { padding:8px 16px; font-size:10px; letter-spacing:.6px; opacity:.85; border-top:1px solid rgba(255,255,255,.25); margin-top:6px; }
        .nav a { display:flex; align-items:center; gap:10px; color:#e6eeff; text-decoration:none; padding:10px 16px; border-radius:8px; margin:6px 8px; }
        .nav a .icon { width:16px; text-align:center; opacity:.95; }
        .nav a.active, .nav a:hover { background:rgba(255,255,255,.12); }
        .logout { padding:10px 16px; border-top:1px solid rgba(255,255,255,.25); }
        .logout form button { background:transparent; color:#e6eeff; border:none; padding:8px 0; cursor:pointer; }
        .content { flex:1; display:flex; flex-direction:column; }
        .topbar { height:56px; background:#fff; border-bottom:1px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between; padding:0 16px; gap:12px; position:sticky; top:0; z-index:30; }
        .hamburger { display:none; background:transparent; border:1px solid #e5e7eb; border-radius:6px; font-size:18px; padding:6px 10px; cursor:pointer; }
        .user-pill { display:flex; align-items:center; gap:10px; color:#111827; }
        .user-dot { width:22px; height:22px; border-radius:50%; background:#1f3f77; display:inline-block; }
        .avatar { width:28px; height:28px; border-radius:50%; object-fit:cover; }
        .container { padding:18px; }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:16px; }
        /* Welcome banner */
        .welcome-banner { background:#254a84; color:#fff; border-radius:12px; padding:12px 16px; display:flex; align-items:center; justify-content:space-between; }
        .welcome-left { font-weight:600;color: #FFFFFF; }
        .welcome-close { background:transparent; color:#fff; border:none; font-size:18px; line-height:1; cursor:pointer; }
        /* Responsive */
        @media (max-width: 900px) {
            .sidebar { position:fixed; inset:0 auto 0 0; transform: translateX(-100%); transition:.25s; z-index:40; }
            .sidebar.open { transform:none; }
            .content { margin-left:0; }
            #btn-close-sidebar { display:inline-block !important; }
            .hamburger { display:inline-block; }
        }
    </style>
</head>
<body>
<div class="layout">
    @include('partials.sidebar')
    <div class="content">
        <div class="topbar">
            <button class="hamburger" id="btn-open-sidebar" aria-label="Toggle sidebar">☰</button>
            <div class="user-pill" style="margin-left:auto;">
                <span>{{ auth()->user()->name ?? '' }}</span>
                @if(auth()->user() && auth()->user()->photo_path)
                    <img class="avatar" src="{{ asset('storage/' . auth()->user()->photo_path) }}" alt="avatar">
                @else
                    <span class="user-dot"></span>
                @endif
            </div>
        </div>
        <div class="container">
            @yield('content')
        </div>
    </div>
</div>
<script>
    (function(){
        const sidebar = document.getElementById('app-sidebar');
        const openBtn = document.getElementById('btn-open-sidebar');
        const closeBtn = document.getElementById('btn-close-sidebar');
        if (openBtn && sidebar) openBtn.addEventListener('click', function(e){ e.stopPropagation(); sidebar.classList.toggle('open'); });
        if (closeBtn && sidebar) closeBtn.addEventListener('click', function(){ sidebar.classList.remove('open'); });
        document.addEventListener('click', function(e){
            if (!sidebar.classList.contains('open')) return;
            if (!sidebar.contains(e.target) && e.target !== openBtn) sidebar.classList.remove('open');
        });
    })();
</script>
</body>
</html> 