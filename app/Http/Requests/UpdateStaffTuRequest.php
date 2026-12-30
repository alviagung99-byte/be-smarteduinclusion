<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStaffTuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $staffTu = $this->route('staff_tu');

        return [
            'email' => ['sometimes', 'email', Rule::unique('users', 'email')->ignore($staffTu->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'nip' => ['nullable', 'string', 'max:30', Rule::unique('staff_tu', 'nip')->ignore($staffTu->id)],
            'nama_lengkap' => ['sometimes', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
        ];
    }
}
