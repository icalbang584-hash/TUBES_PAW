<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang di Aneka Furniture</title>
</head>
<body style="font-family: Arial, sans-serif; background: #faf7f2; color: #3b342e; padding: 24px;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #e6ddd1; border-radius: 10px; padding: 28px;">
        <h2 style="margin-top: 0; color: #7c5c43;">Pendaftaran Akun Berhasil</h2>
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        <p>Terima kasih telah mendaftar di <strong>Aneka Furniture</strong>. Akun pelanggan Anda sudah aktif dan dapat langsung digunakan untuk memesan furnitur ready stock maupun custom.</p>
        <table style="width: 100%; border-collapse: collapse; margin: 16px 0; background: #faf7f2;">
            <tr>
                <td style="padding: 8px 12px; color: #756b62; width: 35%;">Nama</td>
                <td style="padding: 8px 12px; font-weight: bold;">{{ $user->name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; color: #756b62;">Email Login</td>
                <td style="padding: 8px 12px; font-weight: bold;">{{ $user->email }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; color: #756b62;">No. HP</td>
                <td style="padding: 8px 12px; font-weight: bold;">{{ $user->no_hp }}</td>
            </tr>
        </table>
        <p>Anda dapat masuk melalui halaman login untuk mulai memilih produk dan memantau progres pesanan Anda.</p>
        <p style="margin-bottom: 0; font-size: 13px; color: #756b62;">
            Salam hangat,<br>
            <strong>Aneka Furniture</strong><br>
            Jl. Laksamana Malahayati No.18, Pd. Bambu, Kec. Duren Sawit, Jakarta Timur 13430
        </p>
    </div>
</body>
</html>
