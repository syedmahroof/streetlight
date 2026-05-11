<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'avatar', 'locale', 'district_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements HasLocalePreference
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function preferredLocale(): string
    {
        return $this->locale ?? 'en';
    }

    public function isCitizen(): bool
    {
        return $this->role === 'citizen';
    }

    public function isRepresentative(): bool
    {
        return $this->role === 'representative';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function representative(): HasOne
    {
        return $this->hasOne(Representative::class);
    }

    public function upvotes(): HasMany
    {
        return $this->hasMany(ComplaintUpvote::class);
    }
}
