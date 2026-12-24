<?php

namespace App\Models;

use App\Enums\DiscountType;
use App\Enums\RedemptionMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferDetails extends Model
{
    use HasFactory;

    protected $fillable = [
        'listing_id',
        'discount_type',
        'discount_value',
        'redemption_method',
        'redemption_instructions',
    ];

    protected function casts(): array
    {
        return [
            'discount_type' => DiscountType::class,
            'discount_value' => 'decimal:2',
            'redemption_method' => RedemptionMethod::class,
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function benefitLabel(): string
    {
        return match ($this->discount_type) {
            DiscountType::Percentage => $this->discount_value.'% off',
            DiscountType::Fixed => 'FCFA '.number_format((float) $this->discount_value, 0).' off',
            DiscountType::BuyOneGetOne => 'Buy one, get one free',
            DiscountType::FreeItem => 'Free item included',
            DiscountType::Descriptive => 'Special offer',
        };
    }
}
