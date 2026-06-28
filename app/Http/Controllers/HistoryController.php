<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\User;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Display assessment history with trend chart.
     */
    public function index()
    {
        $user = auth()->user();

        $assessments = Assessment::where('user_id', $user->id)
            ->with('scores.dimension')
            ->orderBy('completed_at', 'asc')
            ->get();

        // Prepare trend chart data
        $trendLabels = $assessments->map(fn ($a) => $a->completed_at->format('M Y'))->toArray();
        $trendData = $assessments->pluck('total_ik')->toArray();

        // Reverse for table display (newest first)
        $tableAssessments = $assessments->reverse()->values();

        return view('history.index', [
            'user' => $user,
            'assessments' => $tableAssessments,
            'trendLabels' => $trendLabels,
            'trendData' => $trendData,
        ]);
    }

    /**
     * Show detail of a specific assessment.
     */
    public function show($id)
    {
        $assessment = Assessment::with('scores.dimension')->findOrFail($id);

        return view('history.show', [
            'assessment' => $assessment,
            'user' => auth()->user(),
        ]);
    }
}
