<?php

namespace App\Http\Requests\Portal;

use App\Enums\OpportunityType;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOpportunityApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Student;
    }

    public function rules(): array
    {
        $kind = $this->input('opportunity_type');
        $requiresEducation = in_array($kind, [OpportunityType::Scholarship->value, OpportunityType::Grant->value], true);
        $requiresAvailability = in_array($kind, [OpportunityType::Training->value, OpportunityType::Mentorship->value, OpportunityType::Volunteer->value], true);

        return [
            'opportunity_type' => ['required', Rule::enum(OpportunityType::class)],
            'phone' => ['required', 'string', 'max:40'],
            'cover_letter' => ['required', 'string', 'min:20', 'max:4000'],
            'resume_url' => ['nullable', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'experience' => ['nullable', 'string', 'max:3000'],
            'institution' => [$requiresEducation ? 'required' : 'nullable', 'string', 'max:160'],
            'course' => [$requiresEducation ? 'required' : 'nullable', 'string', 'max:160'],
            'year_of_study' => ['nullable', 'string', 'max:40'],
            'availability' => [$requiresAvailability ? 'required' : 'nullable', 'string', 'max:1200'],
        ];
    }

    public function messages(): array
    {
        return [
            'resume_url.regex' => 'Your CV or portfolio link must start with http:// or https://.',
            'cover_letter.min' => 'Please write at least 20 characters so the business can understand your application.',
        ];
    }
}
