<?php

namespace App\Http\Controllers;

use App\Models\ExerciseHistory;
use App\Models\Patient;
use App\Models\PatientFollowUp;
use App\Services\FollowUpProgressService;
use App\Services\RehabProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProgressMonitoringController extends Controller
{
    public function __construct(
        private RehabProgressService $progress,
        private FollowUpProgressService $followUpProgress
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'follow_up_status' => [
                'nullable',
                Rule::in(['all', 'pending', 'reviewed', 'urgent']),
            ],
            'report_from' => [
                'nullable', 'date_format:Y-m-d', 'before_or_equal:today',
            ],
            'report_to' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
                ...($request->filled('report_from')
                    ? ['after_or_equal:report_from']
                    : []),
            ],
        ]);

        $search = trim((string) ($filters['search'] ?? ''));
        $followUpFilter = $filters['follow_up_status'] ?? 'pending';
        $reportFrom = $filters['report_from'] ?? null;
        $reportTo = $filters['report_to'] ?? null;

        $patients = Patient::query()
            ->with('exerciseHistories')
            ->withCount([
                'followUps',
                'followUps as pending_follow_ups_count' =>
                    fn ($query) => $query->whereNull('reviewed_at'),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere(
                            'medical_record_number',
                            'like',
                            "%{$search}%"
                        );
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $summaries = $patients->getCollection()
            ->mapWithKeys(fn (Patient $patient) => [
                $patient->id => $this->progress->forPatient($patient, 30),
            ]);

        $stats = [
            'patients' => Patient::count(),

            'active_7_days' => Patient::whereHas(
                'exerciseHistories',
                function ($query) {
                    $query->where(
                        'performed_at',
                        '>=',
                        now()->subDays(6)->startOfDay()
                    )->where('performed_at', '<=', now());
                }
            )->count(),

            'sessions_30_days' => ExerciseHistory::whereBetween(
                'performed_at',
                [now()->subDays(29)->startOfDay(), now()]
            )->count(),

            'follow_ups_30_days' => PatientFollowUp::whereBetween(
                'reported_on',
                [
                    today()->subDays(29)->toDateString(),
                    today()->toDateString(),
                ]
            )->count(),

            'pending_follow_ups' => PatientFollowUp::whereNull(
                'reviewed_at'
            )->count(),

            'urgent_follow_ups' => PatientFollowUp::whereNull(
                'reviewed_at'
            )->where('has_red_flags', true)->count(),
        ];

        $followUpQueue = PatientFollowUp::query()
            ->with('patient')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('patient', function ($patient) use ($search) {
                    $patient->where(function ($matches) use ($search) {
                        $matches->where('name', 'like', "%{$search}%")
                            ->orWhere(
                                'medical_record_number',
                                'like',
                                "%{$search}%"
                            );
                    });
                });
            })
            ->when(
                $followUpFilter === 'pending',
                fn ($query) => $query->whereNull('reviewed_at')
            )
            ->when(
                $followUpFilter === 'reviewed',
                fn ($query) => $query->whereNotNull('reviewed_at')
            )
            ->when(
                $followUpFilter === 'urgent',
                fn ($query) => $query
                    ->where('has_red_flags', true)
                    ->whereNull('reviewed_at')
            )
            ->when(
                $reportFrom,
                fn ($query) => $query->whereDate(
                    'reported_on', '>=', $reportFrom
                )
            )
            ->when(
                $reportTo,
                fn ($query) => $query->whereDate(
                    'reported_on', '<=', $reportTo
                )
            )
            ->orderByDesc('has_red_flags')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'follow_up_page')
            ->withQueryString();

        return view('progress.index', compact(
            'patients',
            'summaries',
            'stats',
            'search',
            'followUpQueue',
            'followUpFilter',
            'reportFrom',
            'reportTo'
        ));
    }

    public function show(Request $request, Patient $patient)
    {
        $period = RehabProgressService::parsePeriod(
            $request->input('period')
        );

        $summary = $this->progress->forPatient($patient, $period);
        $followUpSummary = $this->followUpProgress->forPatient(
            $patient,
            $period
        );

        $isOwnProgress = false;

        return view('progress.show', compact(
            'patient',
            'summary',
            'period',
            'isOwnProgress',
            'followUpSummary'
        ));
    }

    public function mine(Request $request)
    {
        $patient = Auth::user()->patient;

        $period = RehabProgressService::parsePeriod(
            $request->input('period')
        );

        $summary = $patient
            ? $this->progress->forPatient($patient, $period)
            : null;

        $followUpSummary = $patient
            ? $this->followUpProgress->forPatient($patient, $period)
            : null;

        $isOwnProgress = true;

        return view('progress.show', compact(
            'patient',
            'summary',
            'period',
            'isOwnProgress',
            'followUpSummary'
        ));
    }
}