<?php

namespace App\Http\Requests;

use App\Models\PatientFollowUp;
use App\Support\FollowUpOptions as Options;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePatientFollowUpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPasien()
            && $this->user()->is_active;
    }

    public function rules(): array
    {
        $motorKeys = array_merge(
            array_keys(Options::MOTOR_TASKS),
            array_keys(Options::TEST_TASKS)
        );

        $rules = [
            'submission_token' => [
                'required',
                'uuid',
            ],

            'reported_on' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'affected_side' => [
                'required',
                Rule::in(array_keys(Options::SIDES)),
            ],

            'complaints' => [
                'required',
                'array',
                'min:1',
                'max:8',
            ],

            'complaints.*' => [
                'required',
                'string',
                'distinct',
                Rule::in(array_keys(Options::COMPLAINTS)),
            ],

            'complaint_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'pain_level' => [
                'required',
                'integer',
                'between:0,10',
            ],

            'stiffness_level' => [
                'required',
                'integer',
                'between:0,10',
            ],

            'fatigue_level' => [
                'nullable',
                'integer',
                'between:0,10',
            ],

            'motor_abilities' => [
                'required',
                'array:'.implode(',', $motorKeys),
            ],

            'activities' => [
                'nullable',
                'array:'.implode(
                    ',',
                    array_keys(Options::ACTIVITIES)
                ),
            ],

            'walking_ability' => [
                'required',
                Rule::in(array_keys(Options::WALKING_ABILITIES)),
            ],

            'walking_aid' => [
                'required',
                Rule::in(array_keys(Options::WALKING_AIDS)),
            ],

            'falls_count' => [
                'required',
                'integer',
                'between:0,100',
            ],

            'near_falls_count' => [
                'required',
                'integer',
                'between:0,100',
            ],

            'gait_observations' => [
                'nullable',
                'array',
                'max:6',
            ],

            'gait_observations.*' => [
                'required',
                'string',
                'distinct',
                Rule::in(array_keys(Options::GAIT_OBSERVATIONS)),
            ],

            'exercise_days' => [
                'required',
                'integer',
                'between:0,7',
            ],

            'exercise_minutes' => [
                'nullable',
                'integer',
                'between:0,10080',
            ],

            'patient_notes' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'red_flags' => [
                'required',
                'array',
                'min:1',
                'max:7',
            ],

            'red_flags.*' => [
                'required',
                'string',
                'distinct',
                Rule::in(array_keys(Options::RED_FLAGS)),
            ],
        ];

        /*
         * Kemampuan gerak khusus kaki terdampak.
         */
        foreach (array_keys(Options::MOTOR_TASKS) as $key) {
            $rules['motor_abilities.'.$key] = [
                'required',
                Rule::in(array_keys(Options::MOTOR_ABILITIES)),
            ];
        }

        /*
         * Tes rehabilitasi menggunakan PICOBOT.
         */
        foreach (array_keys(Options::TEST_TASKS) as $key) {
            $rules['motor_abilities.'.$key] = [
                'required',
                Rule::in(array_keys(Options::TEST_RESULTS)),
            ];
        }

        /*
         * Aktivitas sehari-hari.
         */
        foreach (array_keys(Options::ACTIVITIES) as $key) {
            $rules['activities.'.$key] = [
                'nullable',
                Rule::in(array_keys(Options::ACTIVITY_ABILITIES)),
            ];
        }

        /*
         * Data klinis hanya boleh dicatat oleh petugas.
         */
        $protected = [
            ...PatientFollowUp::CLINICAL_FIELDS,
            'patient_id',
            'submitted_by',
            'reviewed_by',
            'reviewed_at',
            'review_version',
            'status',
            'has_red_flags',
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
                /*
                 * Pilihan eksklusif.
                 */
                $exclusiveGroups = [
                    'complaints' => ['none'],
                    'red_flags' => ['none'],
                    'gait_observations' => [
                        'none',
                        'not_assessed',
                    ],
                ];

                foreach ($exclusiveGroups as $field => $exclusive) {
                    $values = $this->input($field);

                    if (
                        is_array($values)
                        && count($values) > 1
                        && array_intersect(
                            array_filter($values, 'is_string'),
                            $exclusive
                        )
                    ) {
                        $validator->errors()->add(
                            $field,
                            'Pilihan tidak ada atau belum dinilai '
                            .'tidak boleh digabung dengan pilihan lain.'
                        );
                    }
                }

                /*
                 * Validasi durasi latihan.
                 */
                if (
                    in_array(
                        $this->input('exercise_days'),
                        [0, '0'],
                        true
                    )
                    && is_numeric(
                        $this->input('exercise_minutes')
                    )
                    && (float) $this->input('exercise_minutes') > 0
                ) {
                    $validator->errors()->add(
                        'exercise_minutes',
                        'Durasi latihan harus 0 atau kosong '
                        .'jika tidak ada hari latihan.'
                    );
                }

                /*
                 * Validasi penggunaan alat PICOBOT.
                 */
                $movement = $this->input(
                    'motor_abilities.movement_10min'
                );

                $walking = $this->input(
                    'motor_abilities.walk_30steps'
                );

                $walkingAid = $this->input('walking_aid');

                $performedResults = [
                    'completed',
                    'partial',
                    'assisted',
                    'unable',
                ];

                $movementPerformed = in_array(
                    $movement,
                    $performedResults,
                    true
                );

                $walkingPerformed = in_array(
                    $walking,
                    $performedResults,
                    true
                );

                /*
                 * Jika minimal satu tes sudah dicoba,
                 * PICOBOT harus dipilih.
                 */
                if (
                    ($movementPerformed || $walkingPerformed)
                    && $walkingAid !== 'picobot'
                ) {
                    $validator->errors()->add(
                        'walking_aid',
                        'Pilih alat PICOBOT apabila tes gerak '
                        .'atau tes jalan sudah dilakukan.'
                    );
                }

                /*
                 * Jika kedua tes belum dilakukan,
                 * alat belum boleh dicatat sebagai digunakan.
                 */
                if (
                    $movement === 'not_assessed'
                    && $walking === 'not_assessed'
                    && $walkingAid === 'picobot'
                ) {
                    $validator->errors()->add(
                        'walking_aid',
                        'Pilih belum dilakukan apabila '
                        .'kedua tes belum dilaksanakan.'
                    );
                }

                /*
                 * Bila tes berjalan belum dilakukan,
                 * kemampuan berjalan boleh tetap
                 * dilaporkan berdasarkan aktivitas sehari-hari.
                 * Tidak perlu membuat hasil tes berjalan palsu.
                 */
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'between' => ':attribute harus antara :min dan :max.',
            'in' => 'Pilihan :attribute tidak valid.',
            'prohibited' =>
                ':attribute hanya dapat diatur oleh petugas.',

            'reported_on.before_or_equal' =>
                'Tanggal follow-up tidak boleh di masa depan.',

            'reported_on.date_format' =>
                'Tanggal follow-up tidak valid.',

            'red_flags.required' =>
                'Pilih gejala baru atau tidak ada gejala baru.',
        ];
    }

    public function attributes(): array
    {
        return [
            'reported_on' => 'tanggal follow-up',
            'affected_side' => 'kaki yang terdampak stroke',
            'complaints' => 'keluhan',
            'pain_level' => 'tingkat nyeri',
            'stiffness_level' => 'tingkat kekakuan',
            'fatigue_level' => 'tingkat kelelahan',

            'motor_abilities.hip' => 'gerakan panggul',
            'motor_abilities.knee' => 'gerakan lutut',
            'motor_abilities.ankle' =>
                'gerakan pergelangan kaki',
            'motor_abilities.toes' => 'gerakan jari kaki',

            'motor_abilities.movement_10min' =>
                'hasil tes gerak 10 menit',

            'motor_abilities.walk_30steps' =>
                'hasil tes berjalan 30 langkah',

            'walking_ability' => 'kemampuan berjalan',
            'walking_aid' => 'penggunaan alat PICOBOT',
            'falls_count' => 'jumlah jatuh',
            'near_falls_count' => 'jumlah hampir jatuh',
            'exercise_days' => 'jumlah hari latihan',
            'exercise_minutes' => 'durasi latihan',
            'red_flags' => 'gejala baru',
        ];
    }
}
