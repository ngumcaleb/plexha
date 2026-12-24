<?php

namespace App\Models;

use App\Enums\BusinessStatus;
use App\Support\Slug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Business extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_user_id',
        'category_id',
        'name',
        'slug',
        'description',
        'phone',
        'email',
        'website',
        'social_links',
        'address',
        'location_text',
        'logo_path',
        'cover_path',
        'verification_status',
    ];

    protected function casts(): array
    {
        return [
            'verification_status' => BusinessStatus::class,
            'social_links' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Business $business) {
            if (empty($business->slug)) {
                $business->slug = Slug::unique($business->name, static::class);
            }
        });
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function reviewActions(): MorphMany
    {
        return $this->morphMany(ReviewAction::class, 'subject');
    }

    public function isPubliclyListed(): bool
    {
        return $this->verification_status === BusinessStatus::Verified
            && optional($this->owner)->isActive();
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', BusinessStatus::Verified);
    }
}
