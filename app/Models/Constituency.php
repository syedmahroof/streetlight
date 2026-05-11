<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Constituency extends Model
{
    protected $fillable = ['name', 'name_ml', 'district_id', 'type', 'number'];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function representatives(): HasMany
    {
        return $this->hasMany(Representative::class);
    }

    public function activeRepresentative(): HasOne
    {
        return $this->hasOne(Representative::class)->where('is_active', true)->latestOfMany();
    }
}
