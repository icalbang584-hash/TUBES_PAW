<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $role = $request->input('role');

        $daftarUser = User::withCount('pesanan')
            ->when($cari, function ($q, $c) {
                $q->where(function ($sub) use ($c) {
                    $sub->where('name', 'like', "%{$c}%")
                        ->orWhere('email', 'like', "%{$c}%")
                        ->orWhere('no_hp', 'like', "%{$c}%");
                });
            })
            ->when($role, fn ($q, $r) => $q->where('role', $r))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('daftarUser', 'cari', 'role'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,15}$/', 'unique:users,no_hp'],
            'alamat' => ['nullable', 'string'],
            'role' => ['required', 'in:admin,pelanggan'],
            'password' => ['required', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ], [
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'no_hp.regex' => 'No. HP hanya boleh angka (10–15 digit).',
            'no_hp.unique' => 'Nomor HP tersebut sudah digunakan akun lain.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus kombinasi huruf dan angka.',
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return back()->with('success', 'Akun pengguna baru berhasil dibuat.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['required', 'regex:/^[0-9]{10,15}$/', Rule::unique('users', 'no_hp')->ignore($user->id)],
            'alamat' => ['nullable', 'string'],
            'role' => ['required', 'in:admin,pelanggan'],
            'password' => ['nullable', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ], [
            'no_hp.regex' => 'No. HP hanya boleh angka (10–15 digit).',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.regex' => 'Password baru harus kombinasi huruf dan angka.',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
