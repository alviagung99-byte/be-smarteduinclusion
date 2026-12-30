<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBadgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $badgeId = $this->route('badge')?->id;

        return [
            'nama' => ['sometimes', 'string', 'max:255', Rule::unique('badge', 'nama')->ignore($badgeId)],
            'deskripsi' => ['nullable', 'string'],
            'ikon' => ['nullable', 'string', 'max:255'],
            'syarat_jenis' => ['sometimes', 'in:total_poin,jumlah_selesai,skor_sempurna'],
            'syarat_nilai' => ['sometimes', 'integer', 'min:1'],
            'poin_bonus' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
