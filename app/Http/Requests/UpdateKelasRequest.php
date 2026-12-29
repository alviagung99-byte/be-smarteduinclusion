<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kelas = $this->route('kelas');

        return [
            'nama_kelas' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id),
            ],
            'tingkat' => ['nullable', 'string', 'max:20'],
            'tahun_ajaran' => ['nullable', 'string', 'max:20'],
            'wali_kelas_id' => ['nullable', 'exists:guru,id'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }
}
