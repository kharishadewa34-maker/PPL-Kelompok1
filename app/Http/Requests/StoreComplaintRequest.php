<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'description.required' => 'Isi keluhan wajib diisi.',
            'description.string' => 'Isi keluhan harus berupa teks.',
            'description.max' => 'Isi keluhan maksimal 2000 karakter.',
        ];
    }
}
