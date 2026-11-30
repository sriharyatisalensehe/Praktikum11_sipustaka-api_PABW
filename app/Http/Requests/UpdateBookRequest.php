<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['sometimes', 'required', 'string', 'max:200'],
            'penulis' => ['sometimes', 'required', 'string', 'max:150'],
            'penerbit' => ['sometimes', 'required', 'string', 'max:150'],
            'tahun_terbit' => ['sometimes', 'required', 'integer', 'min:1000', 'max:2100'],
            'stok' => ['sometimes', 'required', 'integer', 'min:0'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'cover.max' => 'Ukuran file cover maksimal 2 MB (2048 KB).',
            'cover.mimes' => 'Format file cover harus jpg, jpeg, atau png.',
            'cover.image' => 'File cover harus berupa gambar.',
            'cover.uploaded' => 'File cover gagal diunggah, periksa ukuran file.',
        ];
    }
}