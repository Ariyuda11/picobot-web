<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExerciseHistory extends Model
{
    /**
     * Jenis latihan yang dapat dipilih saat mencatat riwayat latihan.
     * Untuk menambah / mengubah pilihan, cukup ubah daftar ini.
     */
    public const EXERCISE_TYPES = [
        'Latihan Bergerak Berjalan',
        'Latihan Bergerak Otomatis',
    ];

    protected $fillable = [
        'patient_id',
        'recorded_by',
        'exercise_name',
        'intensity',
        'duration_minutes',
        'repetitions',
        'pain_level',
        'notes',
        'performed_at',
    ];

    protected function casts(): array
    {
        return [
            'performed_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
