<?php

namespace App\Enums;

enum OpportunityType: string
{
    case Job = 'job';
    case Internship = 'internship';
    case Scholarship = 'scholarship';
    case Training = 'training';
    case Mentorship = 'mentorship';
    case Volunteer = 'volunteer';
    case Competition = 'competition';
    case Grant = 'grant';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Job => 'Job',
            self::Internship => 'Internship',
            self::Scholarship => 'Scholarship',
            self::Training => 'Training',
            self::Mentorship => 'Mentorship',
            self::Volunteer => 'Volunteer work',
            self::Competition => 'Competition',
            self::Grant => 'Grant or funding',
            self::Other => 'Other opportunity',
        };
    }
}
