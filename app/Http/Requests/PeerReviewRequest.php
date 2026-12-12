<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeerReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nilai' => ['required', 'array'],
            'nilai.*.skor' => ['required', 'integer', 'between:1,5'],
            'nilai.*.komentar' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai.required' => 'Isi skor untuk rekan kelompok.',
            'nilai.*.skor.required' => 'Skor wajib dipilih untuk setiap rekan.',
            'nilai.*.skor.between' => 'Skor harus antara 1 sampai 5.',
            'nilai.*.komentar.max' => 'Komentar maksimal 500 karakter.',
        ];
    }
}
