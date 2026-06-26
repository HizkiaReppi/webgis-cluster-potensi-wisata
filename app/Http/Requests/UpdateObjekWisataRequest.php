<?php

namespace App\Http\Requests;

use App\Models\ObjekWisata;
use Illuminate\Foundation\Http\FormRequest;

class UpdateObjekWisataRequest extends FormRequest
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
            'kategori' => ['required', 'string', 'in:'.implode(',', array_keys(ObjekWisata::kategoriOptions()))],
            'latitude' => ['required', 'numeric', 'min:-90', 'max:90'],
            'longitude' => ['required', 'numeric', 'min:-180', 'max:180'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelurahan_id.required' => 'Kelurahan wajib dipilih.',
            'kelurahan_id.exists' => 'Kelurahan tidak valid.',
            'nama.required' => 'Nama wisata wajib diisi.',
            'nama.max' => 'Nama wisata maksimal 150 karakter.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori tidak valid.',
            'latitude.required' => 'Latitude wajib diisi.',
            'latitude.numeric' => 'Latitude harus angka.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric' => 'Longitude harus angka.',
        ];
    }
}
