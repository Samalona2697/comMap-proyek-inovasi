<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentScore;
use App\Models\Dimension;
use App\Models\Recommendation;
use App\Models\User;

/**
 * AssessmentService
 *
 * Handles all competency calculation logic as defined in the journal:
 * - Dimension Score (Sd): mean(xi) × 100
 * - Competency Index (IK): Σ(Wd × Sd)
 * - Gap Analysis: (Sd - Standard) / Standard × 100%
 * - Category: Beginner < 40 | Intermediate [40,70) | Advanced [70,85) | Expert ≥ 85
 */
class AssessmentService
{
    /**
     * Valid answer scale values (xi).
     * 0 = Belum Pernah, 0.25 = Pernah Dengar, 0.5 = Paham Konsep,
     * 0.75 = Bisa Praktek, 1 = Mahir/Expert
     */
    public const SCALE = [0, 0.25, 0.5, 0.75, 1];

    public const SCALE_LABELS = [
        0    => 'Belum Pernah',
        0.25 => 'Pernah Dengar',
        0.5  => 'Paham Konsep',
        0.75 => 'Bisa Praktek',
        1    => 'Mahir/Expert',
    ];

    /**
     * Calculate dimension score (Sd).
     *
     * Formula: Sd = (Σ(wi·xi) / Σwi) × 100
     * Since each item has equal weight within a dimension,
     * this simplifies to: mean(xi) × 100
     *
     * @param  array<float>  $responses  Array of xi values (0, 0.25, 0.5, 0.75, 1)
     * @return float Score from 0 to 100
     */
    public function calculateDimensionScore(array $responses): float
    {
        if (empty($responses)) {
            return 0.0;
        }

        $sum = array_sum($responses);
        $count = count($responses);

        return round(($sum / $count) * 100, 2);
    }

    /**
     * Calculate the overall Competency Index (IK).
     *
     * Formula: IK = Σ(Wd × Sd)
     *
     * @param  array<string, float>  $dimensionScores  [dimension_slug => Sd]
     * @param  array<string, float>  $weights           [dimension_slug => Wd]
     * @return float The competency index
     */
    public function calculateCompetencyIndex(array $dimensionScores, array $weights): float
    {
        $ik = 0.0;

        foreach ($dimensionScores as $slug => $score) {
            if (isset($weights[$slug])) {
                $ik += $weights[$slug] * $score;
            }
        }

        return round($ik, 2);
    }

    /**
     * Categorize competency level based on IK value.
     *
     * - Beginner:     IK < 40
     * - Intermediate: 40 ≤ IK < 70
     * - Advanced:     70 ≤ IK < 85
     * - Expert:       IK ≥ 85
     *
     * @param  float  $ik
     * @return string
     */
    public function categorize(float $ik): string
    {
        if ($ik < 40) return 'beginner';
        if ($ik < 70) return 'intermediate';
        if ($ik < 85) return 'advanced';
        return 'expert';
    }

    /**
     * Calculate the gap between user score and industry standard.
     *
     * Formula: Gap = (Score - Standard) / Standard × 100%
     *
     * @param  float  $score     User's dimension score (Sd)
     * @param  float  $standard  Industry standard for the dimension
     * @return float  Gap percentage (negative means below standard)
     */
    public function calculateGap(float $score, float $standard): float
    {
        if ($standard == 0) return 0.0;

        return round(($score - $standard) / $standard * 100, 1);
    }

    /**
     * Find the weakest dimension (largest negative gap).
     *
     * @param  array<string, float>  $gaps  [dimension_name => gap%]
     * @return string  Name of the weakest dimension
     */
    public function findWeakestDimension(array $gaps): string
    {
        $weakest = '';
        $lowestGap = PHP_FLOAT_MAX;

        foreach ($gaps as $name => $gap) {
            if ($gap < $lowestGap) {
                $lowestGap = $gap;
                $weakest = $name;
            }
        }

        return $weakest;
    }

    /**
     * Find the strongest dimension (highest score or smallest negative gap).
     *
     * @param  array<string, float>  $scores  [dimension_name => score]
     * @return string  Name of the strongest dimension
     */
    public function findStrongestDimension(array $scores): string
    {
        $strongest = '';
        $highestScore = -1;

        foreach ($scores as $name => $score) {
            if ($score > $highestScore) {
                $highestScore = $score;
                $strongest = $name;
            }
        }

        return $strongest;
    }

    /**
     * Process a complete assessment submission.
     *
     * Steps:
     * 1. Calculate Sd per dimension
     * 2. Calculate IK (competency index)
     * 3. Categorize level
     * 4. Calculate gap per dimension
     * 5. Identify strongest & weakest dimensions
     * 6. Persist all results
     *
     * @param  User  $user
     * @param  array<int, float>  $responses  [question_id => xi_value]
     * @return Assessment
     */
    public function processAssessment(User $user, array $responses): Assessment
    {
        $dimensions = Dimension::with('questions')->orderBy('sort_order')->get();

        $dimensionScores = [];
        $dimensionGaps = [];
        $weights = [];
        $scoreRecords = [];

        foreach ($dimensions as $dimension) {
            // Collect responses for this dimension's questions
            $dimensionResponses = [];
            foreach ($dimension->questions as $question) {
                if (isset($responses[$question->id])) {
                    $value = (float) $responses[$question->id];
                    // Validate value is in allowed scale
                    if (in_array($value, self::SCALE, true)) {
                        $dimensionResponses[] = $value;
                    }
                }
            }

            // Calculate Sd
            $sd = $this->calculateDimensionScore($dimensionResponses);
            $dimensionScores[$dimension->slug] = $sd;
            $weights[$dimension->slug] = $dimension->weight;

            // Calculate Gap
            $gap = $this->calculateGap($sd, $dimension->industry_standard);
            $dimensionGaps[$dimension->name] = $gap;

            // Prepare score record
            $scoreRecords[] = [
                'dimension_id' => $dimension->id,
                'dimension_name' => $dimension->name,
                'score' => $sd,
                'gap_percentage' => $gap,
            ];
        }

        // Calculate IK
        $ik = $this->calculateCompetencyIndex($dimensionScores, $weights);

        // Categorize
        $category = $this->categorize($ik);

        // Find strongest & weakest
        $dimensionNameScores = [];
        foreach ($dimensions as $dim) {
            $dimensionNameScores[$dim->name] = $dimensionScores[$dim->slug] ?? 0;
        }
        $strongest = $this->findStrongestDimension($dimensionNameScores);
        $weakest = $this->findWeakestDimension($dimensionGaps);

        // Persist assessment
        $assessment = Assessment::create([
            'user_id' => $user->id,
            'total_ik' => $ik,
            'category' => $category,
            'strongest_dimension' => $strongest,
            'weakest_dimension' => $weakest,
            'completed_at' => now(),
        ]);

        // Persist dimension scores
        foreach ($scoreRecords as $record) {
            AssessmentScore::create([
                'assessment_id' => $assessment->id,
                'dimension_id' => $record['dimension_id'],
                'score' => $record['score'],
                'gap_percentage' => $record['gap_percentage'],
            ]);
        }

        return $assessment->load('scores.dimension');
    }

    /**
     * Get personalized recommendations based on assessment gaps.
     *
     * @param  Assessment  $assessment
     * @param  int  $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecommendations(Assessment $assessment, int $limit = 6)
    {
        // Get the dimensions sorted by gap (worst first)
        $weakestDimensionIds = $assessment->scores()
            ->orderBy('gap_percentage', 'asc')
            ->pluck('dimension_id')
            ->take(3);

        return Recommendation::whereIn('dimension_id', $weakestDimensionIds)
            ->with('dimension')
            ->limit($limit)
            ->get();
    }
}
