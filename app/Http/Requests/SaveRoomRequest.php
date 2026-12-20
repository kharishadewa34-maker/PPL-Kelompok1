<?php

namespace App\Http\Requests;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveRoomRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        $number = Rule::unique(Room::class, 'number');
        $room = $this->route('room');

        if ($room instanceof Room) {
            $number->ignore($room);
        }

        return [
            'number' => ['required', 'string', 'max:30', $number],
            'monthly_rate' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'is_available' => ['required', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'number.required' => 'Nomor kamar wajib diisi.',
            'number.max' => 'Nomor kamar maksimal 30 karakter.',
            'number.unique' => 'Nomor kamar sudah digunakan.',
            'monthly_rate.required' => 'Tarif bulanan wajib diisi.',
            'monthly_rate.integer' => 'Tarif bulanan harus berupa bilangan bulat.',
            'monthly_rate.min' => 'Tarif bulanan minimal Rp 0.',
            'monthly_rate.max' => 'Tarif bulanan maksimal Rp 4.294.967.295.',
            'is_available.required' => 'Pilih status kamar.',
            'is_available.boolean' => 'Status kamar tidak valid.',
        ];
    }
}
