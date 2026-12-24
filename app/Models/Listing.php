<?php

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Support\Slug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Listing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'business_id',
        'category_id',
        'type',
        'title',
        'slug',
        'description',
        'media',
        'status',
        'start_date',
        'end_date',
        'deadline',
        'event_date',
        'location',
        'is_remote',
        'terms',
        'external_url',
        'submitted_at',
        'approved_at',
        'approved_by',
        'rejection_reason',
        'featured_at',
        'featured_until',
    ];

    protected function casts(): array
    {
        return [
            'type' => ListingType::class,
            'status' => ListingStatus::class,
            'media' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
            'deadline' => 'date',
            'event_date' => 'datetime',
            'is_remote' => 'boolean',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'featured_at' => 'datetime',
            'featured_until' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Listing $listing) {
            if (empty($listing->slug)) {
                $listing->slug = Slug::unique($listing->title, static::class);
            }
        });
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function offerDetails(): HasOne
    {
        return $this->hasOne(OfferDetails::class);
    }

    public function opportunityDetails(): HasOne
    {
        return $this->hasOne(OpportunityDetails::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(OpportunityApplication::class);
    }

    public function savedBy(): HasMany
    {
        return $this->hasMany(SavedListing::class);
    }

    public function reviewActions(): MorphMany
    {
        return $this->morphMany(ReviewAction::class, 'subject');
    }

    public function publicPath(): string
    {
        return route('public.listings.show', ['listing' => $this->slug]);
    }

    public function isCurrentlyActive(): bool
    {
        if ($this->status !== ListingStatus::Approved || ! $this->business->isPubliclyListed()) {
            return false;
        }

        $today = now()->toDateString();

        if ($this->end_date && $this->end_date->toDateString() < $today) {
            return false;
        }

        if ($this->deadline && $this->deadline->toDateString() < $today) {
            return false;
        }

        if ($this->event_date && $this->event_date->toDateString() < $today) {
            return false;
        }

        return true;
    }

    public function isExpired(): bool
    {
        $today = now()->toDateString();

        return collect([$this->end_date, $this->deadline, $this->event_date])
            ->filter()
            ->contains(fn ($date) => $date->toDateString() < $today);
    }

    public function scopePublicActive(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('status', ListingStatus::Approved)
            ->whereHas('business', fn ($b) => $b->verified()
                ->whereHas('owner', fn ($u) => $u->where('status', 'active')))
            ->where(function (Builder $q) use ($today) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
            })
            ->where(function (Builder $q) use ($today) {
                $q->whereNull('deadline')->orWhereDate('deadline', '>=', $today);
            })
            ->where(function (Builder $q) use ($today) {
                $q->whereNull('event_date')->orWhereDate('event_date', '>=', $today);
            });
    }

    public function isFeatured(): bool
    {
        return $this->featured_at !== null
            && ($this->featured_until === null || ! $this->featured_until->isPast());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->whereNotNull('featured_at')
            ->where(function (Builder $q) {
                $q->whereNull('featured_until')->orWhere('featured_until', '>=', now());
            });
    }
}
