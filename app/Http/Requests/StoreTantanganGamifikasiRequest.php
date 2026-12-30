<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTantanganGamifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'aktivitas_gamifikasi_id' => ['required', 'exists:aktivitas_gamifikasi,id'],
            'judul' => ['required', 'string', 'max:255'],
            'instruksi' => ['nullable', 'string'],
            'tingkat_kesulitan' => ['nullable', 'in:dasar,menengah,lanjut'],
            'data_soal' => ['required', 'array', 'min:1'],
            'jawaban_benar' => ['required', 'array', 'min:1'],
            'poin_dasar' => ['nullable', 'integer', 'min:1'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'is_aktif' => ['nullable', 'boolean'],
        ];
    }
}
