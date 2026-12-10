<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePollingUnitRequest extends FormRequest
{
    private const PARTIES = [
        'PDP',
        'DPP',
        'ACN',
        'PPA',
        'CDC',
        'JP',
        'ANPP',
        'LABO',
        'CPP',
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $creatingNew = $this->input('existing_polling_unit') === 'new';

        $rules = [
            'lga_id' => 'required|integer|exists:lga,lga_id',

            'ward_id' => [
                'required',
                'integer',
                Rule::exists('ward', 'ward_id')
                    ->where('lga_id', $this->input('lga_id')),
            ],

            'entered_by' => 'required|string|max:50',

            'existing_polling_unit' => [
                'required',
                Rule::in(array_merge(['new'], $this->pollingUnitIds())),
            ],
        ];

        if ($creatingNew) {
            $rules['polling_unit_id'] = 'required|integer';
            $rules['polling_unit_name'] = 'required|string|max:50';
            $rules['polling_unit_number'] = 'nullable|string|max:50';
            $rules['polling_unit_description'] = 'nullable|string';
        } else {
            $rules['polling_unit_id'] = 'nullable|integer';
            $rules['polling_unit_name'] = 'nullable|string|max:50';
            $rules['polling_unit_number'] = 'nullable|string|max:50';
            $rules['polling_unit_description'] = 'nullable|string';
        }

        foreach (self::PARTIES as $party) {
            $rules["results.{$party}"] = 'required|integer|min:0';
        }

        return $rules;
    }

    private function pollingUnitIds(): array
    {
        if (! $this->filled('ward_id')) {
            return [];
        }

        return app('db')
            ->table('polling_unit')
            ->where('ward_id', (int) $this->input('ward_id'))
            ->where('lga_id', (int) $this->input('lga_id'))
            ->pluck('uniqueid')
            ->map(fn ($id) => (string) $id)
            ->all();
    }

    public function messages(): array
    {
        return [
            'lga_id.exists' => 'The selected Local Government Area does not exist.',
            'lga_id.required' => 'Please select a Local Government Area.',

            'ward_id.exists' => 'The selected ward does not belong to this Local Government Area.',
            'ward_id.required' => 'Please select a ward.',

            'existing_polling_unit.required' => 'Please select a polling unit.',
            'existing_polling_unit.in' => 'The selected polling unit is not in this ward.',

            'entered_by.required' => 'Please enter the name of the person entering these results.',
            'entered_by.max' => 'Entered by may not be longer than 50 characters.',

            'polling_unit_id.required' => 'Please enter the polling unit ID.',
            'polling_unit_id.integer' => 'The polling unit ID must be a number.',

            'polling_unit_name.required' => 'Please enter the polling unit name.',
            'polling_unit_name.max' => 'The polling unit name may not be longer than 50 characters.',

            'polling_unit_number.max' => 'The polling unit number may not be longer than 50 characters.',

            'results.*.required' => 'Every party must have a score, use 0 if there are none.',
            'results.*.integer' => 'Party scores must be whole numbers.',
            'results.*.min' => 'Party scores cannot be negative.',
        ];
    }
}
