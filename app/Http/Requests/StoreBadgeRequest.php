<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBadgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255', 'unique:badge,nama'],
            'deskripsi' => ['nullable', 'string'],
            'ikon' => ['nullable', 'string', 'max:255'],
            'syarat_jenis' => ['required', 'in:total_poin,jumlah_selesai,skor_sempurna'],
            'syarat_nilai' => ['required', 'integer', 'min:1'],
            'poin_bonus' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
