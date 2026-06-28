<?php

namespace App\Http\Controllers;

use App\Services\AssessmentService;
use Illuminate\Http\Request;

class RecommendationController extends Controller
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
                ->with('warning', 'Ikuti asesmen untuk mendapatkan rekomendasi pembelajaran personal Anda.');
        }

        $recommendations = $this->assessmentService->getRecommendations($latestAssessment);

        return view('recommendation.index', compact('user', 'latestAssessment', 'recommendations'));
    }
}
