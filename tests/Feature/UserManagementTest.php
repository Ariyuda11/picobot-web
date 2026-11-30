<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'username' => '@admin123',
            'email' => 'admin@picobot.test',
            'password' => '12345',
            'role' => User::ROLE_ADMIN,
        ]);
    }

    private function makeUser(string $role, array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Pengguna '.uniqid(),
            'username' => 'user_'.uniqid(),
            'email' => uniqid().'@picobot.test',
            'password' => 'password123',
            'role' => $role,
        ], $attributes));
    }

    private function payload(User $user, array $overrides = []): array
    {
        return array_merge([
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active ? '1' : '0',
        ], $overrides);
    }

    public function test_admin_melihat_daftar_dan_filter_pengguna(): void
    {
        $this->makeUser(User::ROLE_PASIEN, ['name' => 'Budi Pasien']);

        $this->actingAs($this->admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Admin Utama')
            ->assertSee('Budi Pasien');

        $this->actingAs($this->admin)
            ->get(route('users.index', ['role' => User::ROLE_PASIEN]))
            ->assertSee('Budi Pasien')
            // Cek username, bukan nama: nama admin yang login selalu tampil di navbar
            ->assertDontSee('@admin123');
    }

    public function test_admin_dapat_menambah_akun_admin_baru(): void
    {
        $this->actingAs($this->admin)
            ->post(route('users.store'), [
                'name' => 'Admin Kedua',
                'username' => '@admin2',
                'email' => 'admin2@picobot.test',
                'role' => User::ROLE_ADMIN,
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'is_active' => '1',
            ])
            ->assertRedirect(route('users.index'));

        $user = User::where('username', '@admin2')->first();
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_role_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->post(route('users.store'), [
                'name' => 'X',
                'username' => 'xxx',
                'email' => 'x@picobot.test',
                'role' => 'superadmin',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertSessionHasErrors('role');
    }

    public function test_admin_dapat_mengubah_role(): void
    {
        $user = $this->makeUser(User::ROLE_PASIEN);

        $this->actingAs($this->admin)
            ->put(route('users.update', $user), $this->payload($user, ['role' => User::ROLE_ADMIN]))
            ->assertRedirect(route('users.index'));

        $this->assertSame(User::ROLE_ADMIN, $user->fresh()->role);
    }

    public function test_reset_password_hanya_jika_diisi(): void
    {
        $user = $this->makeUser(User::ROLE_PASIEN);

        // Tanpa password: password lama tetap
        $this->actingAs($this->admin)
            ->put(route('users.update', $user), $this->payload($user, ['name' => 'Nama Baru']));

        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
        $this->assertSame('Nama Baru', $user->fresh()->name);

        // Dengan password: password diganti
        $this->actingAs($this->admin)
            ->put(route('users.update', $user), $this->payload($user->fresh(), [
                'password' => 'passwordbaru1',
                'password_confirmation' => 'passwordbaru1',
            ]));

        $this->assertTrue(Hash::check('passwordbaru1', $user->fresh()->password));
    }

    public function test_admin_dapat_menonaktifkan_dan_mengaktifkan_akun(): void
    {
        $user = $this->makeUser(User::ROLE_PASIEN);

        $this->actingAs($this->admin)->patch(route('users.toggle-active', $user));
        $this->assertFalse($user->fresh()->is_active);

        $this->actingAs($this->admin)->patch(route('users.toggle-active', $user));
        $this->assertTrue($user->fresh()->is_active);
    }

    public function test_admin_tidak_dapat_menonaktifkan_akun_sendiri(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('users.toggle-active', $this->admin))
            ->assertSessionHasErrors('is_active');

        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_admin_tidak_dapat_mengubah_role_sendiri(): void
    {
        $this->actingAs($this->admin)
            ->put(route('users.update', $this->admin), $this->payload($this->admin, ['role' => User::ROLE_PASIEN]))
            ->assertSessionHasErrors('role');

        $this->assertSame(User::ROLE_ADMIN, $this->admin->fresh()->role);
    }

    public function test_admin_dapat_menonaktifkan_admin_lain(): void
    {
        $otherAdmin = $this->makeUser(User::ROLE_ADMIN);

        $this->actingAs($this->admin)
            ->patch(route('users.toggle-active', $otherAdmin))
            ->assertSessionHasNoErrors();

        $this->assertFalse($otherAdmin->fresh()->is_active);
    }

    public function test_akun_terhubung_data_pasien_tidak_dapat_diubah_rolenya(): void
    {
        $user = $this->makeUser(User::ROLE_PASIEN);

        Patient::create([
            'medical_record_number' => 'RM-UJI-1',
            'name' => 'Pasien Terhubung',
            'gender' => 'Laki-laki',
            'user_id' => $user->id,
        ]);

        $this->actingAs($this->admin)
            ->put(route('users.update', $user), $this->payload($user, ['role' => User::ROLE_ADMIN]))
            ->assertSessionHasErrors('role');

        $this->assertSame(User::ROLE_PASIEN, $user->fresh()->role);
    }

    public function test_username_dan_email_harus_unik(): void
    {
        $user = $this->makeUser(User::ROLE_PASIEN);

        $this->actingAs($this->admin)
            ->put(route('users.update', $user), $this->payload($user, [
                'username' => '@admin123',
                'email' => 'admin@picobot.test',
            ]))
            ->assertSessionHasErrors(['username', 'email']);
    }
}
