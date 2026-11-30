<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewFollowUpRequest;
use App\Models\PatientFollowUp;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FollowUpReviewController extends Controller
{
    public function show(PatientFollowUp $followUp)
    {
        $followUp->load('patient', 'reviewer', 'submitter');

        $patient = $followUp->patient;
        $isAdmin = true;

        return view('patient_follow_ups.show', compact(
            'followUp',
            'patient',
            'isAdmin'
        ));
    }

    public function update(
        ReviewFollowUpRequest $request,
        PatientFollowUp $followUp
    ) {
        $validated = $request->validated();

        DB::transaction(function () use (
            $validated,
            $request,
            $followUp
        ) {
            $current = PatientFollowUp::query()
                ->lockForUpdate()
                ->findOrFail($followUp->id);

            if ((int) $validated['review_version'] !== $current->review_version) {
                throw ValidationException::withMessages([
                    'review_version' =>
                        'Tinjauan telah diperbarui. Muat ulang halaman sebelum menyimpan kembali.',
                ]);
            }

            $data = Arr::only(
                $validated,
                PatientFollowUp::CLINICAL_FIELDS
            );

            foreach (['mmt_scores', 'mas_scores'] as $field) {
                if (! array_key_exists($field, $data)) {
                    continue;
                }

                $scores = [];

                foreach (($data[$field] ?? []) as $side => $muscles) {
                    foreach (($muscles ?? []) as $muscle => $score) {
                        if ($score !== null && $score !== '') {
                            $scores[$side][$muscle] = $field === 'mmt_scores'
                                ? (int) $score
                                : (string) $score;
                        }
                    }
                }

                $data[$field] = $scores ?: null;
            }

            $current->fill($data);
            $current->reviewed_by = $request->user()->id;
            $current->reviewed_at = now();
            $current->review_version++;
            $current->save();

            DB::table('patient_follow_up_reviews')->insert([
                'patient_follow_up_id' => $current->id,
                'reviewed_by' => $request->user()->id,
                'version' => $current->review_version,
                'snapshot' => json_encode(
                    $current->only(PatientFollowUp::CLINICAL_FIELDS),
                    JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
                ),
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('follow-up-reviews.show', $followUp)
            ->with(
                'success',
                'Tinjauan tersimpan dan dapat dilihat oleh pasien.'
            );
    }
}