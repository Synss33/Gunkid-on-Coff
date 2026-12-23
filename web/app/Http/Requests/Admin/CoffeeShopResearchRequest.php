<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CoffeeShopResearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isActiveAdmin() === true;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'menu_name' => ['nullable', 'string', 'max:150'],
            'menu_price_rp' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
            'menu_source_reference' => ['nullable', 'string', 'max:2048'],
            'facility_ids' => ['nullable', 'array'],
            'facility_ids.*' => ['integer', 'exists:facilities,id'],
            'observation_notes' => ['nullable', 'string', 'max:10000'],
            'observed_on' => ['nullable', 'date'],
            'source_reference' => ['nullable', 'string', 'max:2048'],
            'c3_score' => ['nullable', 'numeric', 'between:1,5'],
            'c4_score' => ['nullable', 'numeric', 'between:1,5'],
            'rating' => ['nullable', 'numeric', 'between:1,5'],
            'rating_count' => ['nullable', 'integer', 'min:0'],
            'rating_source_url' => ['nullable', 'url', 'max:2048'],
            'verification_status' => ['required', 'in:pending,verified,rejected'],
        ];
    }
}
