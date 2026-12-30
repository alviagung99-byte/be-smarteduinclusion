<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreLatihanSoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'materi_id' => ['required', 'exists:materi,id'],
            'pertanyaan' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'poin' => ['nullable', 'integer', 'min:1'],
            'pilihan_jawaban' => ['required', 'array', 'min:3', 'max:4'],
            'pilihan_jawaban.*.teks_pilihan' => ['required', 'string', 'max:255'],
            'pilihan_jawaban.*.is_benar' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $pilihan = $this->input('pilihan_jawaban', []);
            if (!is_array($pilihan)) {
                return;
            }

            $jumlahBenar = collect($pilihan)
                ->filter(fn ($item) => filter_var($item['is_benar'] ?? false, FILTER_VALIDATE_BOOLEAN))
                ->count();

            if ($jumlahBenar !== 1) {
                $validator->errors()->add(
                    'pilihan_jawaban',
                    'Harus ada tepat 1 pilihan jawaban yang benar.'
                );
            }
        });
    }
}
