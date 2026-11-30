<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PatientProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'role' => ['required', Rule::in(User::roles())],
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            if (! Auth::user()->is_active) {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'username' =>
                        'Akun Anda telah dinonaktifkan. Silakan hubungi admin.',
                ])->onlyInput('username', 'role');
            }

            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' =>
                'Username, password, atau jenis pengguna tidak sesuai.',
        ])->onlyInput('username', 'role');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(
        Request $request,
        PatientProfileService $profiles
    ) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'alpha_dash',
                'unique:users,username',
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'max:72',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'username.unique' =>
                'Username sudah digunakan. Silakan pilih username lain.',
            'username.alpha_dash' =>
                'Username hanya boleh berisi huruf, angka, garis bawah, dan tanda hubung.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ], [
            'name' => 'nama lengkap',
            'username' => 'username',
            'email' => 'email',
            'password' => 'password',
        ]);

        DB::transaction(function () use ($validated, $profiles) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'] ?? null,
                'password' => $validated['password'],
                'role' => User::ROLE_PASIEN,
                'is_active' => true,
            ]);

            $profiles->ensureFor($user);
        });

        return redirect()
            ->route('login')
            ->withInput([
                'username' => $validated['username'],
                'role' => User::ROLE_PASIEN,
            ])
            ->with(
                'success',
                'Akun pasien aktif dan profil berhasil dibuat. Silakan masuk untuk mengisi follow-up.'
            );
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}