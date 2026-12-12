<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KontribusiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'jam' => ['required', 'numeric', 'min:0.5', 'max:24'],
            'deskripsi' => ['required', 'string', 'min:5', 'max:1000'],
            // Pemeriksaan ukuran, ekstensi, dan MIME (dibaca dari isi file, bukan dari nama saja).
            'bukti' => [
                'nullable',
                'file',
                'max:5120',
                'mimes:jpg,jpeg,png,pdf',
                'mimetypes:image/jpeg,image/png,application/pdf',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal kerja wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal kerja tidak boleh di masa depan.',
            'jam.required' => 'Jam kerja wajib diisi.',
            'jam.min' => 'Jam kerja minimal 0,5 jam.',
            'jam.max' => 'Jam kerja maksimal 24 jam per entri.',
            'deskripsi.required' => 'Deskripsi pekerjaan wajib diisi.',
            'deskripsi.min' => 'Deskripsi terlalu singkat.',
            'bukti.max' => 'Ukuran bukti maksimal 5 MB.',
            'bukti.mimes' => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti.mimetypes' => 'Tipe file bukti tidak diizinkan.',
        ];
    }
}
