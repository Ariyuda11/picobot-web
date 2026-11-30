<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Memastikan setiap role hanya dapat membuka halaman yang menjadi haknya.
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => ucfirst($role).' Uji',
            'username' => $role.'_'.uniqid(),
            'email' => uniqid().'@picobot.test',
            'password' => 'password123',
            'role' => $role,
        ], $attributes));
    }

    public static function adminOnlyRoutes(): array
    {
        return [
            'data pasien' => ['patients.index'],
            'tambah pasien' => ['patients.create'],
            'riwayat latihan' => ['exercise-histories.index'],
            'tambah riwayat latihan' => ['exercise-histories.create'],
            'monitoring progres' => ['progress.index'],
            'kelola pengguna' => ['users.index'],
            'tambah pengguna' => ['users.create'],
        ];
    }

    public static function pasienOnlyRoutes(): array
    {
        return [
            'riwayat latihan saya' => ['my-exercise-histories.index'],
            'progres saya' => ['progress.mine'],
        ];
    }

    #[DataProvider('adminOnlyRoutes')]
    public function test_admin_dapat_membuka_halaman_admin(string $route): void
    {
        $this->actingAs($this->makeUser(User::ROLE_ADMIN))
            ->get(route($route))
            ->assertOk();
    }

    #[DataProvider('adminOnlyRoutes')]
    public function test_pasien_tidak_dapat_membuka_halaman_admin(string $route): void
    {
        $this->actingAs($this->makeUser(User::ROLE_PASIEN))
            ->get(route($route))
            ->assertForbidden();
    }

    #[DataProvider('pasienOnlyRoutes')]
    public function test_admin_tidak_dapat_membuka_halaman_pasien(string $route): void
    {
        $this->actingAs($this->makeUser(User::ROLE_ADMIN))
            ->get(route($route))
            ->assertForbidden();
    }

    public function test_pasien_tidak_dapat_mencatat_latihan_sendiri(): void
    {
        $pasien = $this->makeUser(User::ROLE_PASIEN);

        // Route pencatatan latihan oleh pasien sudah dihapus
        $this->actingAs($pasien)->get('/riwayat-latihan-saya/create')->assertNotFound();

        $this->actingAs($pasien)
            ->post(route('exercise-histories.store'), [])
            ->assertForbidden();
    }

    public function test_dashboard_admin_menampilkan_menu_kelola_pengguna(): void
    {
        $this->actingAs($this->makeUser(User::ROLE_ADMIN))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Kelola Pengguna');

        $this->actingAs($this->makeUser(User::ROLE_PASIEN))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Kelola Pengguna');
    }

    public function test_akun_nonaktif_tidak_dapat_login(): void
    {
        $this->makeUser(User::ROLE_PASIEN, [
            'username' => 'nonaktif',
            'is_active' => false,
        ]);

        $this->post(route('login.process'), [
            'role' => User::ROLE_PASIEN,
            'username' => 'nonaktif',
            'password' => 'password123',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_akun_yang_dinonaktifkan_saat_login_langsung_dikeluarkan(): void
    {
        $user = $this->makeUser(User::ROLE_PASIEN);

        $this->actingAs($user)->get(route('dashboard'))->assertOk();

        $user->update(['is_active' => false]);

        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
