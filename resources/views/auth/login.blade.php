<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Lumyna Distribusi</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<div class="auth-bg">
    <div>
        <div class="auth-card">
            <div class="logo-wrap">
                <x-logo :height="62" />
                <div class="muted" style="font-size:15px">Pencatatan &amp; Distribusi Perlengkapan Ibadah</div>
            </div>

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-ic">
                        <x-icon name="mail" />
                        <input id="email" name="email" type="email" class="input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="admin@lumyna.id" required autofocus>
                    </div>
                    @error('email') <div class="error"><x-icon name="alert" size="sm" />{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-ic">
                        <x-icon name="lock" />
                        <input id="password" name="password" type="password" class="input" placeholder="Masukkan password" required>
                        <button type="button" class="eye" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password'" aria-label="Tampilkan password"><x-icon name="eye" /></button>
                    </div>
                </div>
                <div class="field" style="display:flex;justify-content:space-between;align-items:center">
                    <label class="check" style="margin:0"><input type="checkbox" name="remember"> Ingat saya</label>
                </div>
                <button class="btn btn-primary btn-block" style="padding:14px" type="submit">Masuk ke Sistem <x-icon name="login" /></button>
            </form>

            @if (app()->environment('local'))
            <div class="demo">
                <h4><x-icon name="info" size="sm" /> AKUN DEMO</h4>
                <button type="button" onclick="isi('admin@lumyna.id','admin123')"><span class="dot"></span><span class="mono">admin@lumyna.id</span> <span class="muted">/ admin123 · Admin</span></button>
                <button type="button" onclick="isi('pengurus@masjid.com','pengurus123')"><span class="dot" style="background:#3b82f6"></span><span class="mono">pengurus@masjid.com</span> <span class="muted">/ pengurus123 · Pengurus</span></button>
            </div>
            @endif
        </div>
        <div class="auth-foot">Lumyna · Modul Pencatatan Barang Masuk &amp; Pelacakan Distribusi v1.0</div>
    </div>
</div>
<script>
function isi(e, p) { document.getElementById('email').value = e; document.getElementById('password').value = p; }
</script>
</body>
</html>
