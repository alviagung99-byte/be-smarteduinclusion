<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAktivitasGamifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $aktivitasId = $this->route('aktivitas')?->id;

        return [
            'jenis' => [
                'sometimes',
                'in:matching_mission,counting_adventure,word_builder,story_sequence,memory_challenge,daily_life_mission',
                Rule::unique('aktivitas_gamifikasi', 'jenis')->ignore($aktivitasId),
            ],
            'nama' => ['sometimes', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tingkat_kesulitan' => ['sometimes', 'in:dasar,menengah,lanjut'],
            'is_aktif' => ['sometimes', 'boolean'],
        ];
    }
}
