<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    protected $fillable = [
        'user_id',
        'total_ik',
        'category',
        'strongest_dimension',
        'weakest_dimension',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'total_ik' => 'float',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(AssessmentScore::class);
    }

    /**
     * Get the badge CSS class based on category.
     */
    public function getCategoryBadgeClassAttribute(): string
    {
        return match ($this->category) {
            'beginner'     => 'badge-rose',
            'intermediate' => 'badge-amber',
            'advanced'     => 'badge-lilac',
            'expert'       => 'badge-emerald',
            default        => 'badge-lilac',
        };
    }

    /**
     * Get the formatted category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return ucfirst($this->category);
    }
}
