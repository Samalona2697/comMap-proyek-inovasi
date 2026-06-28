<?php

namespace App\Http\Controllers;

use App\Models\Dimension;
use App\Services\AssessmentService;
use Illuminate\Http\Request;

class CompetencyController extends Controller
{
    public function __construct(
        protected AssessmentService $assessmentService
    ) {}

    public function index()
    {
        $user = auth()->user();
        $latestAssessment = $user->latestAssessment();

        if (!$latestAssessment) {
            return redirect()->route('assessment.create')
                ->with('warning', 'Anda belum memiliki profil kompetensi. Silakan ikuti asesmen terlebih dahulu.');
        }

        $scores = $latestAssessment->scores()->with('dimension')->get();
        $dimensions = Dimension::orderBy('sort_order')->get();

        $radarLabels = $scores->pluck('dimension.name')->toArray();
        $radarData = $scores->pluck('score')->toArray();
        $radarStandards = $scores->map(fn ($s) => $s->dimension->industry_standard)->toArray();

        $gapData = $scores->map(fn ($s) => [
            'name' => $s->dimension->name,
            'score' => $s->score,
            'standard' => $s->dimension->industry_standard,
            'gap' => $s->gap_percentage,
        ])->toArray();

        return view('competency.index', compact('user', 'latestAssessment', 'dimensions', 'scores', 'radarLabels', 'radarData', 'radarStandards', 'gapData'));
    }
}
