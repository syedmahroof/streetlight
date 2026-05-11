<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepresentativeWork extends Model
{
    protected $fillable = [
        'representative_id', 'title', 'title_ml',
        'description', 'description_ml', 'category', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['completed_at' => 'date'];
    }

    public function representative(): BelongsTo
    {
        return $this->belongsTo(Representative::class);
    }

    public function categoryIcon(): string
    {
        return match ($this->category) {
            'infrastructure' => '🏗️',
            'welfare'        => '🤝',
            'education'      => '📚',
            'health'         => '🏥',
            'environment'    => '🌿',
            default          => '📌',
        };
    }
}
