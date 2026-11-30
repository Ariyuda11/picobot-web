<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()->isAdmin()) {
            return view('dashboard');
        }

        $patient = $request->user()->patient;

        $latestFollowUp = $patient?->followUps()
            ->orderByDesc('reported_on')
            ->orderByDesc('id')
            ->first();

        $latestReview = $patient?->followUps()
            ->whereNotNull('reviewed_at')
            ->orderByDesc('reviewed_at')
            ->orderByDesc('id')
            ->first();

        $followUpCount = $patient?->followUps()->count() ?? 0;

        $pendingCount = $patient?->followUps()
            ->whereNull('reviewed_at')
            ->count() ?? 0;

        $exerciseCount = $patient?->exerciseHistories()
            ->whereBetween('performed_at', [
                now()->subDays(29)->startOfDay(),
                now(),
            ])
            ->count() ?? 0;

        return view('patient_portal.dashboard', compact(
            'patient',
            'latestFollowUp',
            'latestReview',
            'followUpCount',
            'pendingCount',
            'exerciseCount'
        ));
    }
}