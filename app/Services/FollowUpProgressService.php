<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\PatientFollowUp;
use Illuminate\Support\Collection;

class FollowUpProgressService
{
    public function forPatient(
        Patient $patient,
        ?int $periodDays = 30
    ): array {
        $query = $patient->followUps()
            ->whereDate('reported_on', '<=', today());

        if ($periodDays !== null) {
            $query->whereDate(
                'reported_on',
                '>=',
                today()->subDays(max(1, $periodDays) - 1)
            );
        }

        return $this->summarize(
            $query->orderBy('reported_on')->orderBy('id')->get()
        );
    }

    public function summarize(Collection $records): array
    {
        $records = $records->sortBy([
            ['reported_on', 'asc'],
            ['id', 'asc'],
        ])->values();

        $first = $records->first();
        $latest = $records->last();

        return [
            'total' => $records->count(),
            'pending' => $records->whereNull('reviewed_at')->count(),
            'urgent' => $records->where('has_red_flags', true)->count(),
            'latest' => $latest,
            'latest_review' => $records
                ->whereNotNull('reviewed_at')
                ->sortByDesc('reviewed_at')
                ->first(),

            'pain_change' => $records->count() > 1
                ? $latest->pain_level - $first->pain_level
                : null,

            'chart' => [
                'labels' => $records->map(
                    fn (PatientFollowUp $report) =>
                        $report->reported_on->format('d/m/Y')
                )->all(),
                'pain' => $records->pluck('pain_level')->all(),
                'stiffness' => $records->pluck('stiffness_level')->all(),
            ],

            'records' => $records,
        ];
    }
}