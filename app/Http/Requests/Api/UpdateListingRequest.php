<?php

namespace App\Http\Requests\Api;

use App\Enums\ListingType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateListingRequest extends FormRequest
{
    use ListingRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = $this->baseListingRules();
        $rules['type'] = ['sometimes', Rule::enum(ListingType::class)];
        foreach ($rules as $key => $rule) {
            if ($key === 'type') {
                continue;
            }
            $requiresPresence = collect($rule)->contains(fn ($r) => is_string($r) && str_starts_with($r, 'required'));
            if ($requiresPresence) {
                $rules[$key] = array_merge(['sometimes'], array_values($rule));
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return $this->withMessages();
    }
}
