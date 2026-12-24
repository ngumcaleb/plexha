<?php

namespace App\Enums;

enum ListingType: string
{
    case Offer = 'offer';
    case Opportunity = 'opportunity';
    case Event = 'event';

    public function label(): string
    {
        return match ($this) {
            self::Offer => 'Discount or offer',
            self::Opportunity => 'Opportunity',
            self::Event => 'Event',
        };
    }
}
