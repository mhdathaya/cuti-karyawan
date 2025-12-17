<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#0b1531; --card:#0e1a3b; --muted:#8aa0c5; --accent:#3756f7; }
        * { box-sizing:border-box; }
        body { margin:0; font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji"; color:white; }
        .wrap { position:relative; min-height:100vh; display:flex; align-items:center; justify-content:center; background:var(--bg); }
        .bg { position:absolute; inset:0; overflow:hidden; }
        .bg-img { width:100%; height:100%; object-fit:cover; object-position:center; filter:brightness(0.6); display:block; }
        .overlay { position:absolute; inset:0; background:linear-gradient(0deg, rgba(4,9,30,.45), rgba(4,9,30,.55)); }
        .card { position:relative; width: min(92vw, 520px); background:rgba(8,16,48,.86); border-radius:16px; padding:28px; box-shadow:0 10px 30px rgba(0,0,0,.35); backdrop-filter: blur(6px); }
        h1 { font-size:24px; margin:6px 0 18px; text-align:center; font-weight:700; }
        label { display:block; font-size:12px; color:var(--muted); margin-bottom:8px; }
        .input { width:100%; background:#0b1736; border:1px solid #1d2a57; color:#cfe0ff; border-radius:8px; padding:10px 12px; outline:none; transition:.15s border-color; }
        .input:focus { border-color:#4d6bff; box-shadow:0 0 0 3px rgba(77,107,255,.15); }
        .field { margin-bottom:14px; }
        .error { color:#ffb4b4; font-size:12px; margin-top:6px; }
        .actions { margin-top:12px; }
        .btn { width:100%; background:var(--accent); color:white; border:none; padding:10px 14px; font-weight:600; border-radius:8px; cursor:pointer; box-shadow:0 6px 16px rgba(55,86,247,.35); }
        .btn:disabled { opacity:.6; cursor:not-allowed; }
        .brand { text-align:center; font-size:12px; color:var(--muted); margin-top:12px; }

        /* Responsive tweaks */
        @media (max-width: 640px) {
            .card { width: min(94vw, 420px); padding:22px; border-radius:14px; }
            h1 { font-size:20px; margin-bottom:14px; }
        }
        @media (max-width: 420px) {
            .card { width: 94vw; padding:18px; }
            h1 { font-size:18px; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="bg">
        <img src="{{ asset('images/login.png') }}" alt="Latar Login" class="bg-img">
    </div>
    <div class="overlay"></div>
    <div class="card">
        <h1>Halaman Login</h1>
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="field">
                <label for="username">Nama Pengguna</label>
                <input id="username" class="input" type="text" name="username" value="{{ old('username') }}" required autofocus>
                @error('username')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" class="input" type="password" name="password" required>
                @error('password')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="actions">
                <button type="submit" class="btn">Gabung</button>
            </div>
        </form>
        <div class="brand">© {{ date('Y') }} Cuti Karyawan</div>
    </div>
</div>
</body>
</html> 