<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAktivitasGamifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis' => [
                'required',
                'in:matching_mission,counting_adventure,word_builder,story_sequence,memory_challenge,daily_life_mission',
                'unique:aktivitas_gamifikasi,jenis',
            ],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tingkat_kesulitan' => ['nullable', 'in:dasar,menengah,lanjut'],
            'is_aktif' => ['nullable', 'boolean'],
        ];
    }
}
