<?php

namespace App\Http\Requests;

use App\Models\Aksesibilitas;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAksesibilitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kelurahan_id' => ['required', 'exists:kelurahans,id'],
            'panjang_jalan_km' => ['required', 'numeric', 'min:0'],
            'kondisi' => ['nullable', 'string', 'in:'.implode(',', array_keys(Aksesibilitas::kondisiOptions()))],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelurahan_id.required' => 'Kelurahan wajib dipilih.',
            'kelurahan_id.exists' => 'Kelurahan tidak valid.',
            'panjang_jalan_km.required' => 'Panjang jalan wajib diisi.',
            'panjang_jalan_km.numeric' => 'Panjang jalan harus angka.',
            'panjang_jalan_km.min' => 'Panjang jalan tidak boleh negatif.',
            'kondisi.in' => 'Kondisi tidak valid.',
        ];
    }
}
