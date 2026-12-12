<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array'],
            'items.*.nilai_dosen' => ['nullable', 'numeric', 'between:0,100'],
            'items.*.umpan_balik' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.nilai_dosen.between' => 'Nilai dosen harus antara 0 sampai 100.',
            'items.*.umpan_balik.max' => 'Umpan balik maksimal 1000 karakter.',
        ];
    }
}
