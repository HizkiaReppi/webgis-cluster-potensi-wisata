<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKecamatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100', 'unique:kecamatans,nama'],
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
