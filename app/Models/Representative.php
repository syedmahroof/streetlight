<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Representative extends Model
{
    protected $fillable = [
        'user_id', 'constituency_id', 'party', 'party_ml',
        'photo', 'bio', 'bio_ml', 'office_address', 'office_phone', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function constituency(): BelongsTo
    {
        return $this->belongsTo(Constituency::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function works(): HasMany
    {
        return $this->hasMany(RepresentativeWork::class)->latest('completed_at');
    }

    public function resolutionRate(): int
    {
        $total = $this->complaints()->count();

        if ($total === 0) {
            return 0;
        }

        return (int) round(
            $this->complaints()->where('status', 'resolved')->count() / $total * 100
        );
    }
}
