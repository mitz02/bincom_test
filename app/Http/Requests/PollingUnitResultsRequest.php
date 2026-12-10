<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PollingUnitResultsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'polling_unit' => 'nullable|integer|exists:polling_unit,uniqueid',
        ];
    }

    public function messages(): array
    {
        return [
            'polling_unit.exists' => 'The selected polling unit does not exist.',
            'polling_unit.integer' => 'Please select a valid polling unit.',
        ];
    }
}
