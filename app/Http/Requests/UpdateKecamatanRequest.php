<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKecamatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kecamatans', 'nama')->ignore($this->route('kecamatan')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kecamatan wajib diisi.',
            'nama.unique' => 'Nama kecamatan sudah ada.',
            'nama.max' => 'Nama kecamatan maksimal 100 karakter.',
        ];
    }
}
