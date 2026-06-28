<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dimension extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'weight',
        'industry_standard',
        'item_count',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'float',
            'industry_standard' => 'integer',
            'item_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function assessmentScores(): HasMany
    {
        return $this->hasMany(AssessmentScore::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }
}
