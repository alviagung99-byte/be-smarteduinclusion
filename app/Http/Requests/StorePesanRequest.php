<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePesanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'penerima_id' => ['required', 'exists:users,id'],
            'siswa_id' => ['nullable', 'exists:siswa,id'],
            'isi_pesan' => ['required', 'string'],
        ];
    }
}
