<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompleteStudentOnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->value === 'student';
    }

    public function rules(): array
    {
        return [
            'institution' => ['nullable', 'string', 'max:160'],
            'course' => ['nullable', 'string', 'max:160'],
            'year_of_study' => ['nullable', 'string', 'max:40'],
            'interests' => ['nullable', 'array', 'max:8'],
            'interests.*' => [
                'string',
                'distinct',
                Rule::exists('categories', 'slug')->where('active', true)->whereNull('deleted_at'),
            ],
            'notification_settings' => ['nullable', 'array'],
            'notification_settings.new_listings' => ['nullable', 'boolean'],
            'notification_settings.expiry_reminders' => ['nullable', 'boolean'],
            'notification_settings.announcements' => ['nullable', 'boolean'],
            'skip' => ['nullable', 'boolean'],
        ];
    }
}
