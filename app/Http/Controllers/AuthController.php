<?php

namespace App\Http\Controllers;

use App\Mail\RegistrasiBerhasilMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid. Contoh yang benar: nama@gmail.com',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 8 karakter (kombinasi huruf dan angka).',
        ]);

        $email = strtolower(trim($data['email']));
        $remember = $request->boolean('remember');

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => "Akun dengan email \"{$email}\" belum terdaftar. Periksa kembali penulisan email atau silakan daftar akun baru.",
            ])->onlyInput('email');
        }

        if (!Hash::check($data['password'], $user->password)) {
            return back()->withErrors([
                'password' => 'Password yang Anda masukkan salah. Pastikan huruf besar/kecil (Caps Lock) dan angka sudah sesuai.',
            ])->onlyInput('email');
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return redirect()->route('pesanan.index')
            ->with('success', 'Berhasil masuk. Selamat datang, ' . $user->name . '!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,15}$/', 'unique:users,no_hp'],
            'alamat' => ['required', 'string', 'min:10'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email harus valid (contoh: nama@gmail.com).',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk atau gunakan email lain.',
            'no_hp.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka (10–15 digit, contoh: 081234567890).',
            'no_hp.unique' => 'Nomor HP ini sudah terdaftar di akun lain.',
            'alamat.required' => 'Alamat lengkap wajib diisi untuk pengiriman.',
            'alamat.min' => 'Tuliskan alamat lebih lengkap (minimal 10 karakter).',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus kombinasi huruf dan angka (contoh: Budi1234).',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password di atas.',
        ]);

        $user = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'no_hp' => trim($data['no_hp']),
            'alamat' => trim($data['alamat']),
            'password' => Hash::make($data['password']),
            'role' => 'pelanggan',
        ]);

        // Kirim notifikasi email pendaftaran (aman jika SMTP belum diset di localhost)
        $statusEmail = 'terkirim';
        try {
            Mail::to($user->email)->send(new RegistrasiBerhasilMail($user));
        } catch (\Throwable $e) {
            $statusEmail = 'log';
            Log::warning('Gagal kirim email registrasi ke ' . $user->email . ': ' . $e->getMessage());
        }

        Auth::login($user);

        $pesan = $statusEmail === 'terkirim'
            ? 'Pendaftaran berhasil! Email konfirmasi telah dikirim ke ' . $user->email . '.'
            : 'Pendaftaran berhasil! Selamat datang di Aneka Furniture.';

        return redirect()->route('pesanan.index')->with('success', $pesan);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari akun.');
    }
}
