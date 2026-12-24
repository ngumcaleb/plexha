<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreListingRequest extends FormRequest
{
    use ListingRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->baseListingRules(), [
            'submit' => ['nullable', 'boolean'],
        ]);
    }

    public function messages(): array
    {
        return $this->withMessages();
    }
}
