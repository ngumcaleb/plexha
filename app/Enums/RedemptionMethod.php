<?php

namespace App\Enums;

enum RedemptionMethod: string
{
    case ShowApp = 'show_app';
    case InStoreCode = 'in_store_code';
    case ExternalLink = 'external_link';
    case ContactBusiness = 'contact_business';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::ShowApp => 'Show this listing in-store',
            self::InStoreCode => 'Use an in-store code',
            self::ExternalLink => 'Redeem via external link',
            self::ContactBusiness => 'Contact the business',
            self::Other => 'See redemption instructions',
        };
    }
}
