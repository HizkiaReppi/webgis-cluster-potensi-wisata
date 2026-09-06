<?php

namespace App\Http\Requests;

use App\Models\ContactMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'subject' => ['required', Rule::in(array_keys(ContactMessage::subjekOptions()))],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            // Kolom umpan untuk bot; pengunjung sungguhan tidak pernah mengisinya.
            'website' => ['nullable', 'prohibited'],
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
            'subject' => 'subjek',
            'message' => 'pesan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama terlalu pendek, minimal 2 karakter.',
            'name.max' => 'Nama maksimal 150 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 150 karakter.',
            'subject.required' => 'Silakan pilih subjek pesan.',
            'subject.in' => 'Subjek yang dipilih tidak dikenali.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan terlalu singkat, mohon jelaskan minimal 10 karakter.',
            'message.max' => 'Pesan maksimal 5.000 karakter.',
            'website.prohibited' => 'Pengiriman ditolak karena terdeteksi sebagai spam.',
        ];
    }
}
