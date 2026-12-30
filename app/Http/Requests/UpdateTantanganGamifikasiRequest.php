<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTantanganGamifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'aktivitas_gamifikasi_id' => ['sometimes', 'exists:aktivitas_gamifikasi,id'],
            'judul' => ['sometimes', 'string', 'max:255'],
            'instruksi' => ['nullable', 'string'],
            'tingkat_kesulitan' => ['sometimes', 'in:dasar,menengah,lanjut'],
            'data_soal' => ['sometimes', 'array', 'min:1'],
            'jawaban_benar' => ['sometimes', 'array', 'min:1'],
            'poin_dasar' => ['sometimes', 'integer', 'min:1'],
            'urutan' => ['sometimes', 'integer', 'min:1'],
            'is_aktif' => ['sometimes', 'boolean'],
        ];
    }
}
