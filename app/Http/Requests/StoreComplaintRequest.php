<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'room_id' => ['nullable', 'required_without:facility_id', 'prohibits:facility_id', 'integer', 'exists:rooms,id'],
            'facility_id' => ['nullable', 'required_without:room_id', 'integer', 'exists:facilities,id'],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'room_id.required_without' => 'Pilih kamar atau fasilitas.',
            'facility_id.required_without' => 'Pilih kamar atau fasilitas.',
            'room_id.prohibits' => 'Pilih salah satu antara kamar dan fasilitas.',
            'description.required' => 'Isi keluhan wajib diisi.',
            'description.string' => 'Isi keluhan harus berupa teks.',
            'description.max' => 'Isi keluhan maksimal 2000 karakter.',
        ];
    }
}
