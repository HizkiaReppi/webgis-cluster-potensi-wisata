<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RunClusteringRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'k' => ['sometimes', 'integer', 'min:2', 'max:10'],
            'max_iterations' => ['sometimes', 'integer', 'min:10', 'max:500'],
            'initialization' => ['sometimes', 'string', 'in:random,kmeans++'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'k.min' => 'Jumlah cluster minimal 2.',
            'k.max' => 'Jumlah cluster maksimal 10.',
            'max_iterations.min' => 'Iterasi minimal 10.',
            'max_iterations.max' => 'Iterasi maksimal 500.',
            'initialization.in' => 'Metode inisialisasi tidak valid.',
        ];
    }
}
