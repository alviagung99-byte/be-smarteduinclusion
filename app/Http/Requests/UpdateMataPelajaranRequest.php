<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMataPelajaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mataPelajaran = $this->route('mata_pelajaran');

        return [
            'kode_mapel' => [
                'sometimes',
                'string',
                'max:20',
                Rule::unique('mata_pelajaran', 'kode_mapel')->ignore($mataPelajaran->kode_mapel, 'kode_mapel'),
            ],
            'nama_mapel' => ['sometimes', 'string', 'max:255'],
        ];
    }
}
