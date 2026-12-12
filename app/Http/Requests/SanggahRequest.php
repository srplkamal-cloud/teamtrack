<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SanggahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan sanggahan wajib diisi.',
            'alasan.min' => 'Alasan sanggahan minimal 10 karakter.',
            'alasan.max' => 'Alasan sanggahan maksimal 1000 karakter.',
        ];
    }
}
