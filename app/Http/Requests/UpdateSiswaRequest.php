<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswa = $this->route('siswa');

        return [
            'email' => ['sometimes', 'email', Rule::unique('users', 'email')->ignore($siswa->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'orang_tua_id' => ['nullable', 'exists:orang_tua,id'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'nis' => ['sometimes', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($siswa->id)],
            'nama_lengkap' => ['sometimes', 'string', 'max:255'],
            'level' => ['nullable', 'in:dasar,menengah,lanjut'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'alamat' => ['nullable', 'string'],
        ];
    }
}
