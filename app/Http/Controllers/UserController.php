<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/**
 * Kelola Pengguna (Admin): daftar akun, tambah akun, ubah role,
 * reset password, serta mengaktifkan / menonaktifkan akun.
 *
 * Hak akses halaman ini diatur di routes/web.php (middleware role:admin).
 */
class UserController extends Controller
{
    // Menampilkan daftar seluruh akun pengguna
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));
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
            ->when(in_array($role, User::roles(), true), fn ($query) => $query->where('role', $role))
            ->when($status === 'aktif', fn ($query) => $query->where('is_active', true))
            ->when($status === 'nonaktif', fn ($query) => $query->where('is_active', false))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => User::count(),
            'per_role' => User::selectRaw('role, count(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role'),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('users.index', compact('users', 'stats', 'search', 'role', 'status'));
    }

    // Menampilkan halaman tambah akun
    public function create()
    {
        return view('users.create');
    }

    // Menyimpan akun baru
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
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    // Menampilkan halaman edit akun
    public function edit(User $user)
    {
        $user->load('patient');

        return view('users.edit', compact('user'));
    }

    // Memperbarui akun (termasuk ubah role dan reset password)
    public function update(Request $request, User $user)
    {
        $validated = $request->validate(
            $this->rules($user),
            $this->messages(),
            $this->attributes()
        );

        $isActive = $request->boolean('is_active');

        $this->guardRoleAndStatusChange($user, $validated['role'], $isActive);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $isActive,
        ];

        // Password hanya diganti jika kolom password diisi (reset password)
        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    // Mengaktifkan / menonaktifkan akun
    public function toggleActive(User $user)
    {
        $newStatus = ! $user->is_active;

        $this->guardRoleAndStatusChange($user, $user->role, $newStatus);

        $user->update(['is_active' => $newStatus]);

        return redirect()
            ->back()
            ->with('success', $newStatus
                ? "Akun {$user->name} berhasil diaktifkan."
                : "Akun {$user->name} berhasil dinonaktifkan.");
    }

    /**
     * Aturan pengaman agar sistem tidak kehilangan akses admin
     * dan data pasien tetap konsisten.
     */
    private function guardRoleAndStatusChange(User $user, string $newRole, bool $newActive): void
    {
        $isSelf = Auth::id() === $user->id;

        // 1. Admin tidak boleh mengubah role atau menonaktifkan akunnya sendiri
        if ($isSelf && $newRole !== $user->role) {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat mengubah role akun Anda sendiri.',
            ]);
        }

        if ($isSelf && ! $newActive) {
            throw ValidationException::withMessages([
                'is_active' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        // 2. Minimal harus tetap ada satu admin aktif.
        //    (Lapisan pengaman tambahan: karena aturan 1, admin yang sedang
        //    login selalu tersisa sebagai admin aktif.)
        $losesAdminAccess = $user->isAdmin()
            && $user->is_active
            && ($newRole !== User::ROLE_ADMIN || ! $newActive);

        if ($losesAdminAccess) {
            $otherActiveAdmins = User::where('role', User::ROLE_ADMIN)
                ->where('is_active', true)
                ->whereKeyNot($user->id)
                ->count();

            if ($otherActiveAdmins === 0) {
                throw ValidationException::withMessages([
                    'role' => 'Harus tetap ada minimal satu akun admin yang aktif.',
                ]);
            }
        }

        // 3. Akun yang terhubung ke data pasien harus tetap ber-role pasien
        if ($newRole !== User::ROLE_PASIEN && $user->patient()->exists()) {
            throw ValidationException::withMessages([
                'role' => 'Akun ini masih terhubung dengan data pasien '
                    .$user->patient->name
                    .'. Lepaskan dulu melalui menu Data Pasien sebelum mengubah role.',
            ]);
        }
    }

    // Aturan validasi; password wajib saat tambah, opsional saat edit
    private function rules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                // Boleh diawali @ (seperti akun admin bawaan), lalu huruf/angka/_/-
                'regex:/^@?[A-Za-z0-9_-]+$/',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'role' => ['required', Rule::in(User::roles())],
            'password' => [
                $user ? 'nullable' : 'required',
                'confirmed',
                Password::min(8),
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'username.regex' => 'Username hanya boleh berisi huruf, angka, _ atau -, dan boleh diawali @.',
            'username.unique' => 'Username sudah digunakan.',
            'email.unique' => 'Email sudah terdaftar.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'username' => 'username',
            'email' => 'email',
            'role' => 'role',
            'password' => 'password',
        ];
    }
}
