<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrangTuaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $orangTua = $this->route('orang_tua');

        return [
            'email' => ['sometimes', 'email', Rule::unique('users', 'email')->ignore($orangTua->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'nama_lengkap' => ['sometimes', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'pekerjaan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
