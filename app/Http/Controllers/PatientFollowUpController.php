<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientFollowUpRequest;
use App\Models\PatientFollowUp;
use App\Services\FollowUpProgressService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PatientFollowUpController extends Controller
{
    public function index(
        Request $request,
        FollowUpProgressService $progress
    ) {
        $patient = $request->user()->patient;

        $status = in_array(
            $request->query('status'),
            ['pending', 'reviewed', 'urgent'],
            true
        ) ? $request->query('status') : 'all';

        $followUps = $patient
            ? $patient->followUps()
                ->when(
                    $status === 'pending',
                    fn ($query) => $query->whereNull('reviewed_at')
                )
                ->when(
                    $status === 'reviewed',
                    fn ($query) => $query->whereNotNull('reviewed_at')
                )
                ->when(
                    $status === 'urgent',
                    fn ($query) => $query->where('has_red_flags', true)
                )
                ->orderByDesc('reported_on')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString()
            : new LengthAwarePaginator([], 0, 10);

        $followUpSummary = $patient
            ? $progress->forPatient($patient, 30)
            : null;

        return view('patient_follow_ups.index', compact(
            'patient',
            'followUps',
            'followUpSummary',
            'status'
        ));
    }

    public function create(Request $request)
    {
        $patient = $request->user()->patient;

        if (! $patient) {
            return redirect()
                ->route('patient-profile.edit')
                ->with('error', 'Lengkapi profil pasien terlebih dahulu.');
        }

        $submissionToken = (string) Str::uuid();

        return view('patient_follow_ups.create', compact(
            'patient',
            'submissionToken'
        ));
    }

    public function store(StorePatientFollowUpRequest $request)
    {
        $patient = $request->user()->patient;

        if (! $patient) {
            return redirect()
                ->route('patient-profile.edit')
                ->with('error', 'Lengkapi profil pasien terlebih dahulu.');
        }

        $validated = $request->safe()->only(
            PatientFollowUp::PATIENT_FIELDS
        );

        $token = $validated['submission_token'];
        unset($validated['submission_token']);

        $validated['has_red_flags'] =
            count(array_diff($validated['red_flags'], ['none'])) > 0;

        $validated['submitted_by'] = $request->user()->id;

        $followUp = $patient->followUps()->firstOrCreate(
            ['submission_token' => $token],
            $validated
        );

        return redirect()
            ->route('patient-follow-ups.show', $followUp)
            ->with(
                'success',
                $followUp->wasRecentlyCreated
                    ? 'Jawaban tersimpan dan tersedia pada monitoring progres admin.'
                    : 'Jawaban ini sudah tersimpan. Tidak ada laporan ganda.'
            );
    }

    public function show(Request $request, PatientFollowUp $followUp)
    {
        $patient = $request->user()->patient;

        abort_unless(
            $patient && (int) $followUp->patient_id === (int) $patient->id,
            404
        );

        $followUp->load('reviewer', 'submitter');
        $isAdmin = false;

        return view('patient_follow_ups.show', compact(
            'followUp',
            'patient',
            'isAdmin'
        ));
    }
}