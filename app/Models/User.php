<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Daftar role
    |--------------------------------------------------------------------------
    | Semua role didefinisikan di sini. Untuk menambah role baru (misalnya
    | surveyor): tambahkan konstanta, masukkan ke ROLE_LABELS, lalu atur
    | route yang boleh diakses melalui middleware role:... di routes/web.php.
    */
    public const ROLE_ADMIN = 'admin';

    public const ROLE_PASIEN = 'pasien';

    public const ROLE_LABELS = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_PASIEN => 'Pasien',
    ];

    /**
     * Nilai bawaan atribut. Akun baru selalu aktif
     * (sama dengan nilai default kolom is_active di database).
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Daftar kode role yang tersedia.
     *
     * @return list<string>
     */
    public static function roles(): array
    {
        return array_keys(self::ROLE_LABELS);
    }

    /**
     * Mengecek apakah pengguna memiliki salah satu role yang diberikan.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    public function isPasien(): bool
    {
        return $this->hasRole(self::ROLE_PASIEN);
    }

    /**
     * Nama role yang ditampilkan di antarmuka.
     */
    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABELS[$this->role] ?? ucfirst((string) $this->role);
    }

    /**
     * Relasi satu akun pengguna dengan satu data pasien.
     */
    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    /**
     * Riwayat latihan yang dicatat oleh akun pengguna.
     */
    public function recordedExerciseHistories(): HasMany
    {
        return $this->hasMany(ExerciseHistory::class, 'recorded_by');
    }
}
