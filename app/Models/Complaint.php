<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    protected $fillable = [
        'user_id', 'representative_id', 'category_id', 'district_id',
        'title', 'description', 'location', 'latitude', 'longitude',
        'pole_number', 'photo', 'status', 'is_public',
        'upvotes_count', 'verified_count', 'views_count',
        'submitter_name', 'submitter_phone',
    ];

    public function displayName(): string
    {
        return $this->user?->name ?? $this->submitter_name ?? 'Anonymous';
    }

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function representative(): BelongsTo
    {
        return $this->belongsTo(Representative::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ComplaintReply::class)->latest();
    }

    public function upvotes(): HasMany
    {
        return $this->hasMany(ComplaintUpvote::class);
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Reported',
            'acknowledged' => 'Verified',
            'in_progress' => 'Under Repair',
            'resolved' => 'Fixed',
            'rejected' => 'Invalid',
            default => 'Unknown',
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pending' => '#ef4444',
            'acknowledged' => '#f59e0b',
            'in_progress' => '#8b5cf6',
            'resolved' => '#22c55e',
            'rejected' => '#6b7280',
            default => '#6b7280',
        };
    }

    /** Marker color for map: red / amber / green */
    public function markerColor(): string
    {
        return match ($this->status) {
            'resolved' => 'green',
            'in_progress', 'acknowledged' => 'amber',
            default => 'red',
        };
    }
}
