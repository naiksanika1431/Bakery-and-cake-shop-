<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeStep extends Model
{
    protected $fillable = [
        'recipe_id',
        'step_number',
        'title',
        'instruction',
        'duration_minutes',
        'temperature',
        'temperature_unit',
        'image',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'temperature' => 'decimal:2',
        ];
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}