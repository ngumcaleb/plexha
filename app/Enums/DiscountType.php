<?php

namespace App\Enums;

enum DiscountType: string
{
    case Percentage = 'percentage';
    case Fixed = 'fixed';
    case BuyOneGetOne = 'buy_one_get_one';
    case FreeItem = 'free_item';
    case Descriptive = 'descriptive';
}
