<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveLeaseRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'starts_on' => ['required', 'date_format:Y-m-d'],
            'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'room_id.required' => 'Pilih kamar.',
            'room_id.exists' => 'Kamar tidak ditemukan.',
            'starts_on.required' => 'Tanggal mulai wajib diisi.',
            'starts_on.date_format' => 'Tanggal mulai tidak valid.',
            'ends_on.required' => 'Tanggal akhir wajib diisi.',
            'ends_on.date_format' => 'Tanggal akhir tidak valid.',
            'ends_on.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
        ];
    }
}
