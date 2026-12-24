<?php

namespace App\Enums;

enum ApplicationMethod: string
{
    case Plexha = 'plexha';
    case ExternalLink = 'external_link';
    case Email = 'email';
    case Contact = 'contact';
    case InPerson = 'in_person';

    public function label(): string
    {
        return match ($this) {
            self::Plexha => 'Apply in Plexha',
            self::ExternalLink => 'Apply via external link',
            self::Email => 'Apply by email',
            self::Contact => 'Contact the organisation',
            self::InPerson => 'Apply in person',
        };
    }
}
