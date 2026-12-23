<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:3', 'max:2000'],
            'suggestion' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'rating.required' => 'Pilih jumlah bintang 1 sampai 5.',
            'rating.integer' => 'Jumlah bintang harus berupa angka bulat.',
            'rating.between' => 'Jumlah bintang harus antara 1 sampai 5.',
            'comment.required' => 'Komentar atau kritik wajib diisi.',
            'comment.min' => 'Komentar atau kritik minimal 3 karakter.',
            'comment.max' => 'Komentar atau kritik maksimal 2000 karakter.',
            'suggestion.max' => 'Saran maksimal 2000 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'email' => 'email',
            'rating' => 'bintang',
            'comment' => 'komentar',
            'suggestion' => 'saran',
        ];
    }
}
