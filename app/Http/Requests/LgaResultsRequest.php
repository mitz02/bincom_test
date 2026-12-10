<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LgaResultsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lga' => 'nullable|integer|exists:lga,lga_id',
        ];
    }

    public function messages(): array
    {
        return [
            'lga.exists' => 'The selected Local Government Area does not exist.',
            'lga.integer' => 'Please select a valid Local Government Area.',
        ];
    }
}
