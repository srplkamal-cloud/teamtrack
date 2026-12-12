<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'bobot' => ['required', 'integer', 'min:1', 'max:5'],
            'tenggat' => ['required', 'date', 'after_or_equal:today'],
            'penanggung_jawab_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul tugas wajib diisi.',
            'bobot.min' => 'Bobot minimal 1.',
            'bobot.max' => 'Bobot maksimal 5.',
            'tenggat.required' => 'Tenggat wajib diisi.',
            'tenggat.after_or_equal' => 'Tenggat tidak boleh di masa lalu.',
            'penanggung_jawab_id.required' => 'Penanggung jawab wajib dipilih.',
        ];
    }
}
