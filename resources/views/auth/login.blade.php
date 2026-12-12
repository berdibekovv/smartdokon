<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kirish — SmartDo‘kon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height:100vh; display:grid; place-items:center; background:linear-gradient(135deg,#0a2540,#1d4ed8); }
        .box { width:100%; max-width:380px; border-radius:18px; }
    </style>
</head>
<body>
<div class="card box shadow-lg p-4 m-3">
    <h3 class="text-center fw-bold text-primary">SmartDo‘kon</h3>
    <p class="text-center text-muted">Tizimga kirish</p>
    @if($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="/login">
        @csrf
        <div class="mb-3">
            <label class="form-label">Login</label>
            <input name="username" value="{{ old('username') }}" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Parol</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Kirish</button>
    </form>
</div>
</body>
</html>
