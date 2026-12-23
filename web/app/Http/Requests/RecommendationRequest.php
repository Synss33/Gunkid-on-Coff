<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RecommendationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius' => ['required', 'numeric', 'gt:0', 'max:100'],
            'visit_purpose' => ['nullable', 'string', 'in:work,relax,family,outdoor,coffee'],
            'budget' => ['nullable', 'string', 'in:any,under_15000,under_25000,under_40000'],
            'facility_codes' => ['nullable', 'array', 'max:7'],
            'facility_codes.*' => ['required', 'string', 'exists:facilities,code'],
            'priority' => ['sometimes', 'array', 'size:5'],
            'priority.*' => ['required', 'in:C1,C2,C3,C4,C5'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $purposePriorities = [
            'work' => ['C2', 'C4', 'C5', 'C1', 'C3'],
            'relax' => ['C3', 'C5', 'C1', 'C2', 'C4'],
            'family' => ['C4', 'C2', 'C1', 'C5', 'C3'],
            'outdoor' => ['C3', 'C4', 'C5', 'C1', 'C2'],
            'coffee' => ['C3', 'C5', 'C1', 'C2', 'C4'],
        ];

        $purpose = $this->input('visit_purpose');
        $priority = $this->input('priority');

        $this->merge([
            'facility_codes' => $this->input('facility_codes', []),
            'priority' => $priority ?: ($purposePriorities[$purpose] ?? ['C1', 'C2', 'C3', 'C4', 'C5']),
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $priority = $this->input('priority', []);
            if (count($priority) === 5 && count(array_unique($priority)) !== 5) {
                $validator->errors()->add('priority', 'Setiap kriteria hanya boleh dipilih satu kali.');
            }
        });
    }
}
