<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Hanya user yang sudah login yang boleh membuat produk baru.
     * Otorisasi role (hanya produsen) akan ditangani di middleware route.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Aturan validasi untuk membuat produk baru.
     * Sesuai skema ERD: name, category, status, evaluation_start_date
     *
     * PRD Section 7: "Validasi data wajib menggunakan Form Requests
     * (jangan validasi inline di Controller)"
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Nama produk: wajib diisi, max 255 karakter
            'name' => ['required', 'string', 'max:255'],

            // Kategori: opsional, max 100 karakter
            'category' => ['nullable', 'string', 'max:100'],

            // Harga satuan: wajib, integer, min 0 (boleh gratis)
            'price' => ['required', 'integer', 'min:0'],

            // Status: harus salah satu dari enum yang terdefinisi di DB
            'status' => ['required', 'in:active,inactive'],

            // Tanggal evaluasi: opsional, tapi harus format tanggal yang valid jika diisi
            // Tidak boleh tanggal di masa depan (evaluasi dimulai hari ini atau sebelumnya)
            'evaluation_start_date' => ['nullable', 'date', 'before_or_equal:today'],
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
            'status.required'                      => 'Status produk wajib dipilih.',
            'status.in'                            => 'Status produk tidak valid.',
            'evaluation_start_date.date'           => 'Format tanggal evaluasi tidak valid.',
            'evaluation_start_date.before_or_equal' => 'Tanggal evaluasi tidak boleh di masa depan.',
        ];
    }
}
