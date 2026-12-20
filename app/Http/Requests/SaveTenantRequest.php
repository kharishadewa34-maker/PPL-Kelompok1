<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveTenantRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'string', 'max:50'],
            'contact' => ['nullable', 'string', 'max:50'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama penghuni wajib diisi.',
            'name.max' => 'Nama penghuni maksimal 255 karakter.',
            'identity_number.required' => 'Nomor identitas wajib diisi.',
            'identity_number.max' => 'Nomor identitas maksimal 50 karakter.',
            'contact.max' => 'Kontak maksimal 50 karakter.',
        ];
    }
}
