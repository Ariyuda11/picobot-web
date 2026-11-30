<?php

namespace Tests\Feature;

use App\Models\ExerciseHistory;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExerciseTypeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Patient $patient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin', 'username' => 'admin', 'email' => 'admin@picobot.test',
            'password' => 'password', 'role' => User::ROLE_ADMIN,
        ]);

        $this->patient = Patient::create([
            'medical_record_number' => 'RM-1', 'name' => 'Pasien', 'gender' => 'Laki-laki',
        ]);
    }

    private function payload(string $exerciseName): array
    {
        return [
            'patient_id' => $this->patient->id,
            'exercise_name' => $exerciseName,
            'intensity' => 'Sedang',
            'duration_minutes' => 20,
            'performed_at' => now()->subHour()->format('Y-m-d H:i'),
        ];
    }

    public function test_form_hanya_menampilkan_dua_jenis_latihan(): void
    {
        $this->actingAs($this->admin)
            ->get(route('exercise-histories.create'))
            ->assertOk()
            ->assertSee('Latihan Bergerak Berjalan')
            ->assertSee('Latihan Bergerak Otomatis')
            ->assertDontSee('Latihan Rentang Gerak Sendi');
    }

    public function test_jenis_latihan_dari_daftar_dapat_disimpan(): void
    {
        $this->actingAs($this->admin)
            ->post(route('exercise-histories.store'), $this->payload('Latihan Bergerak Otomatis'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('exercise_histories', ['exercise_name' => 'Latihan Bergerak Otomatis']);
    }

    public function test_jenis_latihan_di_luar_daftar_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->post(route('exercise-histories.store'), $this->payload('Latihan Keseimbangan'))
            ->assertSessionHasErrors('exercise_name');

        $this->assertDatabaseCount('exercise_histories', 0);
    }

    public function test_data_lama_tetap_dapat_diedit_tanpa_mengganti_jenis_latihan(): void
    {
        $history = $this->patient->exerciseHistories()->create(
            $this->payload('Latihan Keseimbangan') + ['performed_at' => now()->subDay()]
        );

        $this->actingAs($this->admin)
            ->get(route('exercise-histories.edit', $history))
            ->assertSee('Latihan Keseimbangan (data lama)');

        $this->actingAs($this->admin)
            ->put(route('exercise-histories.update', $history), array_merge(
                $this->payload('Latihan Keseimbangan'),
                ['duration_minutes' => 35]
            ))
            ->assertSessionHasNoErrors();

        $this->assertSame(35, (int) $history->fresh()->duration_minutes);
    }
}
