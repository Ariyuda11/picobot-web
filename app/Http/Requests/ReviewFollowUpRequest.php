<?php

namespace App\Http\Requests;

use App\Models\PatientFollowUp;
use App\Support\FollowUpOptions as Options;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReviewFollowUpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin()
            && $this->user()->is_active;
    }

    public function rules(): array
    {
        $rules = [
            'review_version' => ['required', 'integer', 'min:0'],
            'review_notes' => ['required', 'string', 'max:5000'],
            'next_follow_up_date' => ['nullable', 'date_format:Y-m-d'],
            'clinician_name' => ['nullable', 'string', 'max:255'],
            'examined_on' => [
                'nullable', 'date_format:Y-m-d', 'before_or_equal:today',
            ],
            'mmt_scores' => ['nullable', 'array:left,right'],
            'mas_scores' => ['nullable', 'array:left,right'],
            'clinical_gait_notes' => ['nullable', 'string', 'max:4000'],
            'gait_distance_m' => [
                'nullable', 'required_with:gait_duration_seconds',
                'numeric', 'min:0.01', 'max:1000', 'decimal:0,2',
            ],
            'gait_duration_seconds' => [
                'nullable', 'required_with:gait_distance_m',
                'numeric', 'min:0.01', 'max:86400', 'decimal:0,2',
            ],
        ];

        $current = $this->route('followUp');

        $existingSchedule = $current instanceof PatientFollowUp
            ? $current->next_follow_up_date?->format('Y-m-d')
            : null;

        if (
            $existingSchedule === null
            || $this->input('next_follow_up_date') !== $existingSchedule
        ) {
            $rules['next_follow_up_date'][] = 'after_or_equal:today';
        }

        foreach (['left', 'right'] as $side) {
            $rules['mmt_scores.'.$side] = [
                'nullable',
                'array:'.implode(',', array_keys(Options::MMT_MUSCLES)),
            ];

            $rules['mas_scores.'.$side] = [
                'nullable',
                'array:'.implode(',', array_keys(Options::MAS_MUSCLES)),
            ];

            foreach (array_keys(Options::MMT_MUSCLES) as $muscle) {
                $rules["mmt_scores.$side.$muscle"] = [
                    'nullable', 'integer', 'between:0,5',
                ];
            }

            foreach (array_keys(Options::MAS_MUSCLES) as $muscle) {
                $rules["mas_scores.$side.$muscle"] = [
                    'nullable', Rule::in(['0', '1', '1+', '2', '3', '4']),
                ];
            }
        }

        $protected = [
            ...PatientFollowUp::PATIENT_FIELDS,
            'patient_id',
            'submitted_by',
            'reviewed_by',
            'reviewed_at',
            'has_red_flags',
            'status',
        ];

        foreach ($protected as $field) {
            $rules[$field] = ['prohibited'];
        }

        return $rules;
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $current = $this->route('followUp');

                $effective = fn (string $field) =>
                    $this->exists($field)
                        ? $this->input($field)
                        : (
                            $current instanceof PatientFollowUp
                                ? $current->{$field}
                                : null
                        );

                $hasClinicalData = false;

                foreach ([
                    'mmt_scores',
                    'mas_scores',
                    'clinical_gait_notes',
                    'gait_distance_m',
                    'gait_duration_seconds',
                ] as $field) {
                    foreach (Arr::flatten([$effective($field)]) as $value) {
                        if ($value !== null && $value !== '') {
                            $hasClinicalData = true;
                        }
                    }
                }

                if ($hasClinicalData) {
                    if (
                        ! is_string($effective('clinician_name'))
                        || trim($effective('clinician_name')) === ''
                    ) {
                        $validator->errors()->add(
                            'clinician_name',
                            'Nama tenaga kesehatan pemeriksa wajib diisi untuk asesmen klinis.'
                        );
                    }

                    if (! $effective('examined_on')) {
                        $validator->errors()->add(
                            'examined_on',
                            'Tanggal pemeriksaan wajib diisi untuk asesmen klinis.'
                        );
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_with' =>
                ':attribute dan pasangan pengukurannya harus diisi bersama.',
            'review_notes.required' =>
                'Catatan tindak lanjut untuk pasien wajib diisi.',
            'examined_on.before_or_equal' =>
                'Tanggal pemeriksaan tidak boleh di masa depan.',
            'next_follow_up_date.after_or_equal' =>
                'Jadwal baru tidak boleh sebelum hari ini.',
            'prohibited' =>
                'Jawaban asli pasien dan metadata tidak dapat diubah melalui tinjauan.',
            'mmt_scores.*.*.between' =>
                'Nilai MMT harus 0 sampai 5, atau kosong jika belum dinilai.',
            'mmt_scores.*.*.integer' =>
                'Nilai MMT harus bilangan bulat.',
            'mas_scores.*.*.in' =>
                'Nilai MAS hanya boleh 0, 1, 1+, 2, 3, atau 4.',
        ];
    }

    public function attributes(): array
    {
        return [
            'review_notes' => 'catatan tindak lanjut',
            'clinician_name' => 'nama pemeriksa',
            'examined_on' => 'tanggal pemeriksaan',
            'next_follow_up_date' => 'jadwal berikutnya',
            'gait_distance_m' => 'jarak uji berjalan',
            'gait_duration_seconds' => 'waktu uji berjalan',
        ];
    }
}