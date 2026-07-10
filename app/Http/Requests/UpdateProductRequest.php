<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Hanya user yang sudah login yang boleh mengupdate produk.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Aturan validasi untuk update produk.
     * Menggunakan 'sometimes' agar partial update diperbolehkan —
     * hanya field yang dikirim yang divalidasi.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'                  => ['sometimes', 'required', 'string', 'max:255'],
            'category'              => ['sometimes', 'nullable', 'string', 'max:100'],
            'price'                 => ['sometimes', 'required', 'integer', 'min:0'],
            'status'                => ['sometimes', 'required', 'in:active,inactive'],
            'evaluation_start_date' => ['sometimes', 'nullable', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * Pesan error kustom dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required'                       => 'Nama produk wajib diisi.',
            'name.max'                             => 'Nama produk maksimal 255 karakter.',
            'status.in'                            => 'Status produk tidak valid.',
            'evaluation_start_date.date'           => 'Format tanggal evaluasi tidak valid.',
            'evaluation_start_date.before_or_equal' => 'Tanggal evaluasi tidak boleh di masa depan.',
        ];
    }
}
