<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Dimension;
use App\Models\User;
use App\Services\AssessmentService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected AssessmentService $assessmentService
    ) {}

    public function index()
    {
        $user = auth()->user();

        $latestAssessment = $user->latestAssessment();
        $dimensions = Dimension::orderBy('sort_order')->get();

        // Prepare dashboard data
        $dashboardData = [
            'user' => $user,
            'hasAssessment' => $latestAssessment !== null,
            'ik' => $latestAssessment?->total_ik ?? 0,
            'category' => $latestAssessment?->category ?? 'beginner',
            'categoryLabel' => $latestAssessment ? ucfirst($latestAssessment->category) : 'Belum Dinilai',
            'lastDate' => $latestAssessment?->completed_at?->format('d M Y') ?? '-',
            'strongest' => $latestAssessment?->strongest_dimension ?? '-',
            'weakest' => $latestAssessment?->weakest_dimension ?? '-',
            'dimensions' => $dimensions,
        ];

        // Prepare chart data if assessment exists
        if ($latestAssessment) {
            $scores = $latestAssessment->scores()->with('dimension')->get();

            $dashboardData['radarLabels'] = $scores->pluck('dimension.name')->toArray();
            $dashboardData['radarData'] = $scores->pluck('score')->toArray();
            $dashboardData['radarStandards'] = $scores->map(fn ($s) => $s->dimension->industry_standard)->toArray();

            // Gap analysis data
            $dashboardData['gapData'] = $scores->map(fn ($s) => [
                'name' => $s->dimension->name,
                'score' => $s->score,
                'standard' => $s->dimension->industry_standard,
                'gap' => $s->gap_percentage,
            ])->toArray();

            // Strongest score value
            $strongestScore = $scores->sortByDesc('score')->first();
            $dashboardData['strongestScore'] = $strongestScore ? $strongestScore->score : 0;

            // Weakest gap value
            $weakestGap = $scores->sortBy('gap_percentage')->first();
            $dashboardData['weakestGap'] = $weakestGap ? $weakestGap->gap_percentage : 0;

            // Recommendations
            $dashboardData['recommendations'] = $this->assessmentService->getRecommendations($latestAssessment);

            // Total items
            $dashboardData['totalItems'] = $dimensions->sum('item_count');
        }

        return view('dashboard', $dashboardData);
    }
}
