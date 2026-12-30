<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MainTantanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jawaban' => ['required', 'array', 'min:1'],
            'durasi_detik' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
