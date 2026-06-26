<?php

namespace App\Http\Requests;

use App\Models\FasilitasPendukung;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFasilitasPendukungRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kelurahan_id' => ['required', 'exists:kelurahans,id'],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', 'string', 'in:'.implode(',', array_keys(FasilitasPendukung::jenisOptions()))],
            'latitude' => ['required', 'numeric', 'min:-90', 'max:90'],
            'longitude' => ['required', 'numeric', 'min:-180', 'max:180'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelurahan_id.required' => 'Kelurahan wajib dipilih.',
            'kelurahan_id.exists' => 'Kelurahan tidak valid.',
            'nama.required' => 'Nama fasilitas wajib diisi.',
            'nama.max' => 'Nama fasilitas maksimal 150 karakter.',
            'jenis.required' => 'Jenis fasilitas wajib dipilih.',
            'jenis.in' => 'Jenis fasilitas tidak valid.',
            'latitude.required' => 'Latitude wajib diisi.',
            'latitude.numeric' => 'Latitude harus angka.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric' => 'Longitude harus angka.',
        ];
    }
}
