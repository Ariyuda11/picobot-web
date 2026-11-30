<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Menampilkan seluruh pengguna.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $role = $request->input('role');
        $status = $request->input('status');

        $users = User::query()
            ->with('patient')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($role, User::roles(), true),
                fn ($query) => $query->where('role', $role)
            )
            ->when(
                $status === 'aktif',
                fn ($query) => $query->where('is_active', true)
            )
            ->when(
                $status === 'nonaktif',
                fn ($query) => $query->where('is_active', false)
            )
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => User::count(),

            'per_role' => User::query()
                ->selectRaw('role, COUNT(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role'),

            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('users.index', compact(
            'users',
            'stats',
            'search',
            'role',
            'status'
        ));
    }

    /**
     * Form tambah pengguna.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'Akun pengguna berhasil ditambahkan.'
            );
    }

    /**
     * Form edit pengguna.
     */
    public function edit(User $user)
    {
        $user->load('patient');

        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui pengguna.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate(
            $this->rules($user),
            $this->messages(),
            $this->attributes()
        );

        $isActive = $request->boolean('is_active');

        $this->guardRoleAndStatusChange(
            $user,
            $validated['role'],
            $isActive
        );

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'role' => $validated['role'],
            'is_active' => $isActive,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'Akun pengguna berhasil diperbarui.'
            );
    }

    /**
     * Mengaktifkan atau menonaktifkan akun.
     */
    public function toggleActive(User $user)
    {
        $newStatus = ! $user->is_active;

        $this->guardRoleAndStatusChange(
            $user,
            $user->role,
            $newStatus
        );

        $user->update([
            'is_active' => $newStatus,
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                $newStatus
                    ? "Akun {$user->name} berhasil diaktifkan."
                    : "Akun {$user->name} berhasil dinonaktifkan."
            );
    }

    /**
     * Perlindungan pengaturan role dan status akun.
     */
    private function guardRoleAndStatusChange(
        User $user,
        string $newRole,
        bool $newActive
    ): void {
        $isSelf = Auth::id() === $user->id;

        // Admin tidak boleh mengubah role sendiri.
        if ($isSelf && $newRole !== $user->role) {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat mengubah role akun sendiri.',
            ]);
        }

        // Admin tidak boleh menonaktifkan akun sendiri.
        if ($isSelf && ! $newActive) {
            throw ValidationException::withMessages([
                'is_active' =>
                    'Anda tidak dapat menonaktifkan akun sendiri.',
            ]);
        }

        // Pastikan minimal satu admin aktif.
        $losesAdminAccess = $user->isAdmin()
            && $user->is_active
            && (
                $newRole !== User::ROLE_ADMIN
                || ! $newActive
            );

        if ($losesAdminAccess) {
            $otherActiveAdmins = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->where('is_active', true)
                ->whereKeyNot($user->id)
                ->count();

            if ($otherActiveAdmins === 0) {
                throw ValidationException::withMessages([
                    'role' =>
                        'Harus tetap tersedia minimal satu akun admin aktif.',
                ]);
            }
        }

        // Akun dengan data pasien tidak boleh diganti role.
        if (
            $newRole !== User::ROLE_PASIEN
            && $user->patient()->exists()
        ) {
            throw ValidationException::withMessages([
                'role' =>
                    'Akun masih terhubung dengan data pasien. '
                    .'Hubungi pengelola data sebelum mengubah role.',
            ]);
        }
    }

    /**
     * Aturan validasi pengguna.
     */
    private function rules(?User $user = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^@?[A-Za-z0-9_-]+$/',
                Rule::unique('users', 'username')
                    ->ignore($user?->id),
            ],

            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user?->id),
            ],

            'role' => [
                'required',
                Rule::in(User::roles()),
            ],

            'password' => [
                $user ? 'nullable' : 'required',
                'string',
                'confirmed',
                Password::min(8),
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * Pesan validasi.
     */
    private function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',

            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.unique' => 'Username sudah digunakan.',
            'username.regex' =>
                'Username hanya boleh menggunakan huruf, angka, '
                .'underscore, tanda hubung, dan boleh diawali @.',

            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',

            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Jenis pengguna tidak valid.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' =>
                'Konfirmasi password tidak sesuai.',
        ];
    }

    /**
     * Nama field dalam pesan validasi.
     */
    private function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'username' => 'username',
            'email' => 'email',
            'role' => 'jenis pengguna',
            'password' => 'password',
            'is_active' => 'status akun',
        ];
    }
}
