<?php

namespace App\Models;

use App\Enums\ApplicationMethod;
use App\Enums\OpportunityType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpportunityDetails extends Model
{
    use HasFactory;

    protected $fillable = [
        'listing_id',
        'opportunity_type',
        'eligibility',
        'application_method',
        'application_url',
        'application_contact',
        'organisation_name',
    ];

    protected function casts(): array
    {
        return [
            'application_method' => ApplicationMethod::class,
            'opportunity_type' => OpportunityType::class,
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function applicationTarget(): ?string
    {
        return $this->application_url ?: $this->application_contact;
    }

    public function applicationEmail(): ?string
    {
        if ($this->application_method !== ApplicationMethod::Email || ! $this->application_contact) {
            return null;
        }

        return preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $this->application_contact, $matches)
            ? $matches[0]
            : null;
    }

    public function applicationHref(?string $subject = null): ?string
    {
        if ($this->application_method === ApplicationMethod::ExternalLink && $this->application_url) {
            return $this->application_url;
        }

        if ($email = $this->applicationEmail()) {
            return 'mailto:'.$email.($subject ? '?subject='.rawurlencode($subject) : '');
        }

        return null;
    }
}
