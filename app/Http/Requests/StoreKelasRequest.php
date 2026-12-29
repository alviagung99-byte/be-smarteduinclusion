<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kelas' => ['required', 'string', 'max:50', 'unique:kelas,nama_kelas'],
            'tingkat' => ['nullable', 'string', 'max:20'],
            'tahun_ajaran' => ['nullable', 'string', 'max:20'],
            'wali_kelas_id' => ['nullable', 'exists:guru,id'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }
}
