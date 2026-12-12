<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PutusSanggahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keputusan' => ['required', 'in:diterima,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'keputusan.required' => 'Keputusan wajib dipilih.',
            'keputusan.in' => 'Keputusan harus diterima atau ditolak.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
