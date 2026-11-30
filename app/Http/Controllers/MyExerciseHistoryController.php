<?php

namespace App\Http\Controllers;

use App\Models\ExerciseHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Riwayat latihan milik pasien yang sedang login (hanya melihat).
 * Pencatatan latihan dilakukan oleh admin/tim pendamping.
 */
class MyExerciseHistoryController extends Controller
{
    // Menampilkan riwayat latihan milik pasien yang sedang login
    public function index(Request $request)
    {
        $patient = Auth::user()->patient;
        $search = trim((string) $request->input('search'));

        $histories = null;
        $stats = [
            'total' => 0,
            'today' => 0,
            'average_duration' => 0,
        ];

        if ($patient) {
            $baseQuery = fn () => ExerciseHistory::where('patient_id', $patient->id);

            $histories = $baseQuery()
                ->when($search !== '', function ($query) use ($search) {
                    $query->where('exercise_name', 'like', "%{$search}%");
                })
                ->latest('performed_at')
                ->paginate(10)
                ->withQueryString();

            $stats = [
                'total' => $baseQuery()->count(),
                'today' => $baseQuery()->whereDate('performed_at', today())->count(),
                'average_duration' => (int) round($baseQuery()->avg('duration_minutes') ?? 0),
            ];
        }

        return view('my_exercise_histories.index', compact('patient', 'histories', 'stats', 'search'));
    }

    // Menampilkan detail riwayat latihan milik pasien
    public function show(ExerciseHistory $exerciseHistory)
    {
        $patient = Auth::user()->patient;

        abort_unless(
            $patient && $exerciseHistory->patient_id === $patient->id,
            403,
            'Anda tidak memiliki akses ke riwayat latihan ini.'
        );

        $exerciseHistory->load(['patient', 'recorder']);

        return view('my_exercise_histories.show', compact('exerciseHistory'));
    }
}
