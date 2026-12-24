<?php

namespace App\Http\Requests\Api;

use App\Enums\ApplicationMethod;
use App\Enums\DiscountType;
use App\Enums\ListingType;
use App\Enums\OpportunityType;
use App\Enums\RedemptionMethod;
use Illuminate\Validation\Rule;

trait ListingRules
{
    public function baseListingRules(): array
    {
        return [
            'type' => ['required', Rule::enum(ListingType::class)],
            'category_id' => ['required', 'exists:categories,id,active,1'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'media' => ['nullable', 'array', 'max:4'],
            'media.*' => ['image', 'mimes:jpg,jpeg,jfif,png,webp', 'max:4096'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'deadline' => ['nullable', 'date', 'after_or_equal:start_date'],
            'event_date' => ['required_if:type,event', 'nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:255'],
            'is_remote' => ['nullable', 'boolean'],
            'terms' => ['nullable', 'string', 'max:5000'],
            'external_url' => ['nullable', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'offer' => ['required_if:type,offer', 'nullable', 'array'],
            'offer.discount_type' => ['required_with:offer', Rule::enum(DiscountType::class)],
            'offer.discount_value' => ['required_if:offer.discount_type,percentage,fixed', 'nullable', 'numeric', 'min:0'],
            'offer.redemption_method' => ['required_with:offer', Rule::enum(RedemptionMethod::class)],
            'offer.redemption_instructions' => ['nullable', 'string', 'max:2000'],
            'opportunity' => ['required_if:type,opportunity', 'nullable', 'array'],
            'opportunity.opportunity_type' => ['nullable', Rule::enum(OpportunityType::class)],
            'opportunity.eligibility' => ['nullable', 'string', 'max:3000'],
            'opportunity.application_method' => ['required_with:opportunity', Rule::enum(ApplicationMethod::class)],
            'opportunity.application_url' => ['required_if:opportunity.application_method,external_link', 'nullable', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'opportunity.application_contact' => [
                'required_if:opportunity.application_method,email,contact,in_person',
                'nullable',
                'string',
                'max:255',
                Rule::when($this->input('opportunity.application_method') === 'email', ['email']),
            ],
            'opportunity.organisation_name' => ['nullable', 'string', 'max:160'],
        ];
    }

    public function withMessages(): array
    {
        return [
            'end_date.after_or_equal' => 'The end date cannot be before the start date.',
            'deadline.after_or_equal' => 'The deadline cannot be before the start date.',
            'event_date.after_or_equal' => 'The event date cannot be before the start date.',
            'external_url.regex' => 'The link must start with http:// or https://.',
            'opportunity.application_url.regex' => 'The application link must start with http:// or https://.',
        ];
    }
}
