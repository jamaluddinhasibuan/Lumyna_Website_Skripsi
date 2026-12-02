<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · Lumyna</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-bg">
    <div class="auth-card center">
        <div style="font-size:56px;font-weight:900;color:var(--primary)">{{ $code }}</div>
        <h2 style="margin:6px 0 8px">{{ $title }}</h2>
        <p class="muted">{{ $message }}</p>
        <a href="{{ url('/') }}" class="btn btn-primary" style="margin-top:12px">Kembali ke beranda</a>
    </div>
</div>
</body>
</html>
