<?php

namespace App\Http\Controllers;

use App\Models\Dimension;
use App\Models\User;
use App\Services\AssessmentService;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function __construct(
        protected AssessmentService $assessmentService
    ) {}

    /**
     * Show the multi-step assessment wizard form.
     */
    public function create()
    {
        $dimensions = Dimension::with(['questions' => function ($q) {
            $q->orderBy('order');
        }])->orderBy('sort_order')->get();

        return view('assessment.create', [
            'dimensions' => $dimensions,
            'user' => auth()->user(),
        ]);
    }

    /**
     * Process and store the assessment results.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Validate that all responses are valid scale values
        $validated = $request->validate([
            'responses' => 'required|array',
            'responses.*' => 'required|numeric|in:0,0.25,0.5,0.75,1',
        ]);

        // Process assessment through service
        $assessment = $this->assessmentService->processAssessment(
            $user,
            $validated['responses']
        );

        return redirect()->route('assessment.result', $assessment);
    }

    /**
     * Show assessment result page.
     */
    public function result($id)
    {
        $assessment = \App\Models\Assessment::with('scores.dimension')->findOrFail($id);
        $dimensions = Dimension::orderBy('sort_order')->get();
        $recommendations = $this->assessmentService->getRecommendations($assessment);

        $scores = $assessment->scores()->with('dimension')->get();

        return view('assessment.result', [
            'assessment' => $assessment,
            'user' => auth()->user(),
            'dimensions' => $dimensions,
            'recommendations' => $recommendations,
            'radarLabels' => $scores->pluck('dimension.name')->toArray(),
            'radarData' => $scores->pluck('score')->toArray(),
            'radarStandards' => $scores->map(fn ($s) => $s->dimension->industry_standard)->toArray(),
            'gapData' => $scores->map(fn ($s) => [
                'name' => $s->dimension->name,
                'score' => $s->score,
                'standard' => $s->dimension->industry_standard,
                'gap' => $s->gap_percentage,
            ])->toArray(),
        ]);
    }
}
