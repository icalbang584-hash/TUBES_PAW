<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Aneka Furniture</title>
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
        .reg-card {
            width: 100%;
            max-width: 940px;
            background: #fff;
            border: 1px solid var(--af-border);
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            box-shadow: 0 20px 45px rgba(99, 72, 50, .12);
        }
        .reg-left { padding: 34px 38px; }
        .reg-right { background: var(--af-soft); overflow: hidden; }
        .reg-right img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .form-control {
            background: var(--af-bg);
            border: 1.5px solid var(--af-border);
            border-radius: 10px;
            padding: 9px 13px;
            font-size: 14px;
            color: var(--af-text);
        }
        .form-control:focus {
            background: #fff;
            border-color: var(--af-primary);
            box-shadow: 0 0 0 3px rgba(124, 92, 67, .15);
        }
        .form-hint { font-size: 12px; color: var(--af-muted); margin-top: 3px; }
        .btn-reg {
            background: var(--af-primary);
            color: #fff;
            border: 0;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            border-radius: 10px;
            padding: 12px;
        }
        .btn-reg:hover { background: var(--af-primary-dark); color: #fff; }
        @media (max-width: 768px) {
            .reg-card { grid-template-columns: 1fr; max-width: 500px; }
            .reg-right { display: none; }
            .reg-left { padding: 26px 22px; }
        }
    </style>
</head>
<body>

<div class="reg-card">
    <div class="reg-left">
        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none text-muted small mb-3">
            <img src="{{ asset('images/logo-aneka.png') }}" alt="Aneka Furniture" style="height:28px;">
            <span>&larr; Kembali ke Katalog</span>
        </a>

        <h2 class="fw-bold mb-1" style="font-family: 'Montserrat', sans-serif;">Daftar Akun Pelanggan</h2>
        <p class="text-muted small mb-3">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color:var(--af-primary);">Masuk di sini</a></p>

        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 small rounded-3">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" novalidate>
            @csrf
            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda" required>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1">Email Aktif</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="contoh: budi@gmail.com" required>
                    <div class="form-hint">Notifikasi pendaftaran akan dikirim ke email ini.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1">No. WhatsApp / HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror" placeholder="081234567890" required>
                    <div class="form-hint">Hanya angka, 10–15 digit.</div>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1">Alamat Lengkap</label>
                <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" placeholder="Jl. ..., RT/RW, Kelurahan, Kota" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Contoh: Budi1234" required>
                    <div class="form-hint">Min. 8 karakter, kombinasi huruf &amp; angka.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-reg w-100">Daftar Sekarang</button>
        </form>
    </div>

    <div class="reg-right">
        <img src="{{ asset('images/aneka-furniture-login.jpg') }}" alt="Aneka Furniture">
    </div>
</div>

</body>
</html>
