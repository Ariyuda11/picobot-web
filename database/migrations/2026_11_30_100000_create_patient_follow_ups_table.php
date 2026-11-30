<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_follow_ups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('submitted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->uuid('submission_token');
            $table->date('reported_on');
            $table->string('affected_side', 10);

            $table->json('complaints');
            $table->text('complaint_notes')->nullable();

            $table->unsignedTinyInteger('pain_level');
            $table->unsignedTinyInteger('stiffness_level');
            $table->unsignedTinyInteger('fatigue_level')->nullable();

            $table->json('motor_abilities');
            $table->json('activities')->nullable();

            $table->string('walking_ability', 30);
            $table->string('walking_aid', 30);

            $table->unsignedSmallInteger('falls_count')->default(0);
            $table->unsignedSmallInteger('near_falls_count')->default(0);

            $table->json('gait_observations')->nullable();

            $table->unsignedTinyInteger('exercise_days');
            $table->unsignedSmallInteger('exercise_minutes')->nullable();

            $table->text('patient_notes')->nullable();

            $table->json('red_flags');
            $table->boolean('has_red_flags')->default(false);

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedInteger('review_version')->default(0);

            $table->text('review_notes')->nullable();
            $table->date('next_follow_up_date')->nullable();

            $table->string('clinician_name')->nullable();
            $table->date('examined_on')->nullable();

            $table->json('mmt_scores')->nullable();
            $table->json('mas_scores')->nullable();

            $table->text('clinical_gait_notes')->nullable();
            $table->decimal('gait_distance_m', 7, 2)->nullable();
            $table->decimal('gait_duration_seconds', 9, 2)->nullable();

            $table->timestamps();

            $table->unique(['patient_id', 'submission_token']);
            $table->index(['patient_id', 'reported_on']);
            $table->index(['reviewed_at', 'has_red_flags']);
        });

        Schema::create('patient_follow_up_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_follow_up_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedInteger('version');
            $table->json('snapshot');
            $table->timestamp('created_at');

            $table->unique(
                ['patient_follow_up_id', 'version'],
                'follow_up_review_version_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_follow_up_reviews');
        Schema::dropIfExists('patient_follow_ups');
    }
};