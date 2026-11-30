<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientFollowUp extends Model
{
    public const PATIENT_FIELDS = [
        'reported_on',
        'affected_side',
        'complaints',
        'complaint_notes',
        'pain_level',
        'stiffness_level',
        'fatigue_level',
        'motor_abilities',
        'activities',
        'walking_ability',
        'walking_aid',
        'falls_count',
        'near_falls_count',
        'gait_observations',
        'exercise_days',
        'exercise_minutes',
        'patient_notes',
        'red_flags',
        'submission_token',
    ];

    public const CLINICAL_FIELDS = [
        'review_notes',
        'next_follow_up_date',
        'clinician_name',
        'examined_on',
        'mmt_scores',
        'mas_scores',
        'clinical_gait_notes',
        'gait_distance_m',
        'gait_duration_seconds',
    ];

    protected $fillable = [
        ...self::PATIENT_FIELDS,
        ...self::CLINICAL_FIELDS,
        'patient_id',
        'submitted_by',
        'has_red_flags',
        'reviewed_by',
        'reviewed_at',
        'review_version',
    ];

    protected function casts(): array
    {
        return [
            'reported_on' => 'date',
            'examined_on' => 'date',
            'next_follow_up_date' => 'date',
            'reviewed_at' => 'datetime',
            'complaints' => 'array',
            'motor_abilities' => 'array',
            'activities' => 'array',
            'gait_observations' => 'array',
            'red_flags' => 'array',
            'mmt_scores' => 'array',
            'mas_scores' => 'array',
            'has_red_flags' => 'boolean',
            'pain_level' => 'integer',
            'stiffness_level' => 'integer',
            'fatigue_level' => 'integer',
            'falls_count' => 'integer',
            'near_falls_count' => 'integer',
            'exercise_days' => 'integer',
            'exercise_minutes' => 'integer',
            'review_version' => 'integer',
            'gait_distance_m' => 'decimal:2',
            'gait_duration_seconds' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->reviewed_at
            ? 'Sudah ditinjau'
            : 'Menunggu tinjauan';
    }

    public function getGaitSpeedAttribute(): ?float
    {
        if (
            $this->gait_distance_m === null
            || $this->gait_duration_seconds === null
            || (float) $this->gait_duration_seconds <= 0
        ) {
            return null;
        }

        return round(
            (float) $this->gait_distance_m
            / (float) $this->gait_duration_seconds,
            3
        );
    }
}