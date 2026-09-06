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
            'k' => ['sometimes', 'integer', 'min:2', 'max:3'],
            'max_iterations' => ['sometimes', 'integer', 'min:10', 'max:500'],
            'initialization' => ['sometimes', 'string', 'in:random,kmeans++'],
            'n_init' => ['sometimes', 'integer', 'min:1', 'max:50'],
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
            'k.max' => 'Jumlah cluster maksimal 3, karena label potensi hanya mengenal Tinggi, Sedang, dan Rendah. Gunakan menu Evaluasi Nilai K untuk menjajaki k lain tanpa menyimpan hasil.',
            'max_iterations.min' => 'Iterasi minimal 10.',
            'max_iterations.max' => 'Iterasi maksimal 500.',
            'initialization.in' => 'Metode inisialisasi tidak valid.',
            'n_init.min' => 'Pengulangan inisialisasi minimal 1.',
            'n_init.max' => 'Pengulangan inisialisasi maksimal 50.',
        ];
    }
}
