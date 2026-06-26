<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKelurahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kecamatan_id' => ['required', 'exists:kecamatans,id'],
            'nama' => ['required', 'string', 'max:100', 'unique:kelurahans,nama'],
            'polygon_geojson' => ['nullable', 'json'],
            'latitude' => ['nullable', 'numeric', 'min:-90', 'max:90'],
            'longitude' => ['nullable', 'numeric', 'min:-180', 'max:180'],
        ];
    }

    public function messages(): array
    {
        return [
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'kecamatan_id.exists' => 'Kecamatan tidak valid.',
            'nama.required' => 'Nama kelurahan wajib diisi.',
            'nama.unique' => 'Nama kelurahan sudah ada.',
            'nama.max' => 'Nama kelurahan maksimal 100 karakter.',
            'polygon_geojson.json' => 'Format GeoJSON tidak valid.',
            'latitude.numeric' => 'Latitude harus angka.',
            'longitude.numeric' => 'Longitude harus angka.',
        ];
    }
}
