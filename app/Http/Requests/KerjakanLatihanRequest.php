<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KerjakanLatihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'materi_id' => ['required', 'exists:materi,id'],
            'jawaban' => ['required', 'array', 'min:1'],
            'jawaban.*.latihan_soal_id' => ['required', 'integer', 'distinct', 'exists:latihan_soal,id'],
            'jawaban.*.pilihan_jawaban_id' => ['required', 'integer', 'exists:pilihan_jawaban,id'],
        ];
    }
}
