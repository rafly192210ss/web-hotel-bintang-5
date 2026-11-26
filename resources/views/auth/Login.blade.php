<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Grand Luxury 5-Star Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --hotel-gold: #c8a96b; --hotel-ink: #17211f; }
        body {
            min-height: 100vh;
            padding: 1.25rem;
            background: linear-gradient(120deg, rgba(15, 25, 22, .86), rgba(15, 25, 22, .48)),
                url("{{ asset('images/hotel.png') }}") center / cover fixed;
        }
        .login-card {
            width: min(100%, 440px);
            padding: clamp(1.75rem, 5vw, 2.75rem);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 1.25rem;
            background: rgba(248, 246, 239, .96);
            color: var(--hotel-ink);
            box-shadow: 0 28px 80px rgba(0,0,0,.32);
            animation: arrive .55s ease-out both;
        }
        .hotel-mark { color: #94733d; font-size: .75rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; }
        .login-card h1 { font-family: Georgia, 'Times New Roman', serif; }
        .form-control { min-height: 48px; border-color: #ded9ce; border-radius: .65rem; }
        .form-control:focus { border-color: var(--hotel-gold); box-shadow: 0 0 0 .22rem rgba(200, 169, 107, .2); }
        .btn-hotel { min-height: 48px; border: 0; border-radius: .65rem; background: var(--hotel-ink); color: #fff; transition: transform .2s ease, background-color .2s ease; }
        .btn-hotel:hover { background: #29443b; color: #fff; transform: translateY(-2px); }
        @keyframes arrive { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">
    <main class="login-card">
        <div class="hotel-mark text-center mb-2">Selamat datang</div>
        <h1 class="h2 text-center mb-2">Grand Luxury Hotel</h1>
        <div class="text-center mb-3" style="color: #b08d50;" aria-label="bintang lima">★★★★★</div>
        <p class="text-center text-secondary mb-4">Masuk untuk melihat fasilitas dan merencanakan pengalaman menginap Anda.</p>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Alamat email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@gmail.com" value="{{ old('email') }}" autocomplete="username" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-hotel w-100 fw-bold">Masuk ke Hotel</button>
        </form>
    </main>
</body>
</html>
