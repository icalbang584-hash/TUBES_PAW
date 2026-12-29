<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Aneka Furniture</title>
    <link rel="icon" href="{{ asset('images/logo-aneka.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --af-bg: #faf7f2;
            --af-soft: #eee4d7;
            --af-border: #e5dbce;
            --af-primary: #7c5c43;
            --af-primary-dark: #634832;
            --af-text: #3e352e;
            --af-muted: #756b62;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Nunito Sans', system-ui, sans-serif;
            color: var(--af-text);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: linear-gradient(180deg, #eadfce 0%, #eadfce 46%, var(--af-bg) 46%, var(--af-bg) 100%);
        }
        .login-card {
            width: 100%;
            max-width: 900px;
            background: #fff;
            border: 1px solid var(--af-border);
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            box-shadow: 0 20px 45px rgba(99, 72, 50, .12);
        }
        .login-left {
            padding: 40px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--af-muted);
            font-size: 13.5px;
            margin-bottom: 18px;
        }
        .back-link:hover { color: var(--af-primary); }
        .login-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.75rem;
            margin-bottom: 6px;
            color: var(--af-text);
        }
        .login-sub { color: var(--af-muted); font-size: 14.5px; margin-bottom: 22px; }
        .form-control {
            background: var(--af-bg);
            border: 1.5px solid var(--af-border);
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 14.5px;
            color: var(--af-text);
        }
        .form-control:focus {
            background: #fff;
            border-color: var(--af-primary);
            box-shadow: 0 0 0 3px rgba(124, 92, 67, .15);
        }
        .form-hint {
            font-size: 12.5px;
            color: var(--af-muted);
            margin-top: 4px;
        }
        .pw-wrap { position: relative; }
        .pw-wrap .form-control { padding-right: 44px; }
        .pw-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: 0;
            color: var(--af-muted);
            font-size: 18px;
            cursor: pointer;
        }
        .btn-login {
            background: var(--af-primary);
            border: 0;
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
            transition: background .18s;
        }
        .btn-login:hover { background: var(--af-primary-dark); color: #fff; }

        /* Sisi kanan: MURNI gambar saja tanpa teks/overlay */
        .login-right {
            background: var(--af-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .login-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        @media (max-width: 768px) {
            .login-card { grid-template-columns: 1fr; max-width: 460px; }
            .login-right { height: 240px; order: -1; }
            .login-left { padding: 28px 24px; }
        }
    </style>
</head>
<body>

<div class="login-card">
    {{-- KIRI: Form Login --}}
    <div class="login-left">
        <a href="{{ route('home') }}" class="back-link">
            <img src="{{ asset('images/logo-aneka.png') }}" alt="Aneka Furniture" style="height:30px;">
            <span>&larr; Kembali ke Katalog</span>
        </a>

        <h1 class="login-title">Masuk</h1>
        <p class="login-sub">Gunakan akun Admin atau Pelanggan Anda untuk melanjutkan.</p>

        @if(session('success'))
            <div class="alert alert-success py-2 px-3 small rounded-3">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger py-2 px-3 small rounded-3">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 small rounded-3">
                <div class="fw-bold mb-1">Tidak dapat masuk:</div>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small mb-1" for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="contoh: nama@gmail.com"
                    required
                    autofocus
                >
                <div class="form-hint">Gunakan format email yang valid (mengandung <code>@</code> dan domain).</div>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small mb-1" for="password">Password</label>
                <div class="pw-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password Anda"
                        required
                    >
                    <button type="button" class="pw-toggle" onclick="togglePassword()" aria-label="Lihat password">
                        <i class="bi bi-eye" id="ikonMata"></i>
                    </button>
                </div>
                <div class="form-hint">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4 small">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted" for="remember">Ingat saya di perangkat ini</label>
            </div>

            <button type="submit" class="btn btn-login w-100">Masuk</button>
        </form>

        <p class="text-center small text-muted mt-4 mb-0">
            Belum punya akun pelanggan?
            <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: var(--af-primary);">Daftar di sini</a>
        </p>
    </div>

    {{-- KANAN: Gambar saja tanpa tulisan apa pun --}}
    <div class="login-right">
        <img src="{{ asset('images/aneka-furniture-login.jpg') }}" alt="Aneka Furniture">
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('ikonMata');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
</body>
</html>
