<?php

namespace App\Services;

use App\Enums\ApplicationMethod;
use App\Models\Listing;
use App\Models\OpportunityApplication;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class OpportunityApplicationService
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function submit(Listing $listing, User $student, array $data): OpportunityApplication
    {
        if ($listing->opportunityDetails?->application_method !== ApplicationMethod::Plexha) {
            throw ValidationException::withMessages(['application' => 'This opportunity does not accept applications in Plexha.']);
        }

        if (($data['opportunity_type'] ?? null) !== $listing->opportunityDetails->opportunity_type->value) {
            throw ValidationException::withMessages(['opportunity_type' => 'The application form does not match this opportunity.']);
        }

        $answers = array_intersect_key($data, array_flip([
            'experience', 'institution', 'course', 'year_of_study', 'availability',
        ]));
        $application = $student->opportunityApplications()->firstOrCreate(
            ['listing_id' => $listing->id],
            [
            'applicant_name' => $student->name,
            'applicant_email' => $student->email,
            'phone' => $data['phone'],
            'cover_letter' => $data['cover_letter'],
            'resume_url' => $data['resume_url'] ?? null,
            'answers' => $answers,
            ]
        );

        if (! $application->wasRecentlyCreated) {
            throw ValidationException::withMessages(['application' => 'You have already applied for this opportunity.']);
        }

        $this->notifications->send(
            $listing->business->owner,
            'new_opportunity_application',
            null,
            [],
            ['listing_id' => $listing->id, 'application_id' => $application->id],
            'New opportunity application',
            $student->name.' applied for "'.$listing->title.'".'
        );

        return $application;
    }
}
