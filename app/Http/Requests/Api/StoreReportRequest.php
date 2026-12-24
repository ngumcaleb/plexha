<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_type' => ['required', Rule::in(['listing', 'business'])],
            'subject_id' => ['required', 'integer'],
            'reason' => ['required', Rule::in(['inaccurate', 'expired', 'inappropriate', 'suspicious', 'other'])],
            'details' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
