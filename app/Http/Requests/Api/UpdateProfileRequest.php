<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:120'],
            'institution' => ['nullable', 'string', 'max:160'],
            'course' => ['nullable', 'string', 'max:160'],
            'year_of_study' => ['nullable', 'string', 'max:40'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,jfif,png,webp', 'max:4096'],
            'notification_settings' => ['nullable', 'array'],
            'notification_settings.new_listings' => ['boolean'],
            'notification_settings.expiry_reminders' => ['boolean'],
            'notification_settings.announcements' => ['boolean'],
            'interests_submitted' => ['nullable', 'boolean'],
            'interests' => ['nullable', 'array', 'max:8'],
            'interests.*' => [
                'string',
                'distinct',
                Rule::exists('categories', 'slug')->where('active', true)->whereNull('deleted_at'),
            ],
        ];
    }
}
