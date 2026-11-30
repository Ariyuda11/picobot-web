<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PatientProfileService
{
    public function ensureFor(User $user): Patient
    {
        abort_unless($user->isPasien(), 403);

        return DB::transaction(function () use ($user) {
            $owner = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            return $owner->patient()->firstOrCreate([], [
                'medical_record_number' => 'REG-'.Str::ulid(),
                'name' => $owner->name,
                'gender' => null,
            ]);
        });
    }
}