<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePersonRequest extends FormRequest
{
    /**
     * Tentukan apakah user diizinkan membuat request ini.
     */
    public function authorize(): bool
    {
        return true; // ✅ ubah jadi true biar bisa digunakan
    }

    /**
     * Aturan validasi untuk penyimpanan data orang.
     */
    public function rules(): array
    {
        return [
            'nama' => ['nullable', 'string', 'max:255'],
            'jenis_kelamin' => ['nullable', 'string', 'max:20'],
            'waktu_terdeteksi' => ['nullable', 'date'],
            'foto' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        ];
    }

    /**
     * Pesan kustom untuk validasi (opsional tapi bagus).
     */
    public function messages(): array
    {
        return [
            'nama.max' => 'Nama terlalu panjang, maksimal 255 karakter.',
            'foto.image' => 'File yang dikirim harus berupa gambar.',
            'foto.max' => 'Ukuran gambar maksimal 4MB.',
        ];
    }
}
