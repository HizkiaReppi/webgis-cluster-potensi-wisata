<?php

namespace App\Http\Requests;

use App\Models\Njop;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNjopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kelurahan_id' => ['required', 'exists:kelurahans,id'],
            'zona' => ['required', 'string', 'in:'.implode(',', array_values(Njop::zonaOptions()))],
            'nir' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelurahan_id.required' => 'Kelurahan wajib dipilih.',
            'kelurahan_id.exists' => 'Kelurahan tidak valid.',
            'zona.required' => 'Zona wajib dipilih.',
            'zona.in' => 'Zona tidak valid.',
            'nir.required' => 'NIR wajib diisi.',
            'nir.numeric' => 'NIR harus angka.',
            'nir.min' => 'NIR tidak boleh negatif.',
        ];
    }
}
